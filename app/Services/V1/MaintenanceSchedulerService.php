<?php

namespace App\Services\V1;

use App\Models\V1\Asset;
use App\Models\V1\MaintenanceSchedule;
use App\Models\V1\MaintenanceTemplate;
use App\Models\V1\WorkOrder;
use App\Enums\V1\WorkOrderStatus;
use App\Enums\V1\WorkOrderType;
use App\Enums\V1\WorkOrderPriority;
use App\Enums\V1\MaintenanceScheduleStatus;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;

class MaintenanceSchedulerService
{
    /**
     * Create a maintenance schedule for an asset
     */
    public static function createSchedule(
        Asset $asset,
        MaintenanceTemplate $template,
        ?string $startDate = null,
        ?int $customIntervalDays = null
    ): MaintenanceSchedule {
        $startDate = $startDate ? Carbon::parse($startDate) : now();
        $intervalDays = $customIntervalDays ?? self::getIntervalFromTemplate($template);

        $schedule = MaintenanceSchedule::create([
            'asset_id' => $asset->id,
            'template_id' => $template->id,
            'start_date' => $startDate,
            'next_due_date' => $startDate->copy()->addDays($intervalDays),
            'interval_days' => $intervalDays,
            'status' => MaintenanceScheduleStatus::ACTIVE->value,
        ]);

        // Create initial work order (if lead time allows)
        self::generateWorkOrderForSchedule($schedule);

        return $schedule;
    }

    /**
     * Generate work orders for all due maintenance schedules
     */
    public static function generateDueWorkOrders(): int
    {
        $generated = 0;
        $schedules = MaintenanceSchedule::where('status', MaintenanceScheduleStatus::ACTIVE->value)
            ->whereDate('next_due_date', '<=', now()->addDays(7)) // Look ahead 7 days
            ->with(['asset', 'template'])
            ->get();

        foreach ($schedules as $schedule) {
            try {
                // Check if work order already exists for this schedule
                $existing = WorkOrder::where('asset_id', $schedule->asset_id)
                    ->where('metadata->maintenance_schedule_id', $schedule->id)
                    ->whereIn('status', [WorkOrderStatus::DRAFT->value, WorkOrderStatus::SUBMITTED->value, WorkOrderStatus::APPROVED->value])
                    ->exists();

                if (!$existing) {
                    self::generateWorkOrderForSchedule($schedule);
                    $generated++;
                }
            } catch (Exception $e) {
                Log::error('Failed to generate work order for schedule', [
                    'schedule_id' => $schedule->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $generated;
    }

    /**
     * Generate a work order from a maintenance schedule
     */
    public static function generateWorkOrderForSchedule(MaintenanceSchedule $schedule): ?WorkOrder
    {
        $asset = $schedule->asset;
        $template = $schedule->template;

        if (!$asset || !$template) {
            Log::warning('Missing asset or template for schedule', ['schedule_id' => $schedule->id]);
            return null;
        }

        // Determine priority based on asset criticality + template priority
        $priority = self::determinePriority($asset, $template);

        // Create work order
        $workOrder = WorkOrder::create([
            'work_order_number' => self::generateWorkOrderNumber(),
            'title' => "Preventive Maintenance: {$asset->name} - " . $template->name,
            'type' => WorkOrderType::MAINTENANCE->value,
            'status' => WorkOrderStatus::DRAFT->value,
            'priority' => $priority,
            'asset_id' => $asset->id,
            'location_id' => $asset->location_id,
            'due_at' => $schedule->next_due_date,
            'description' => "Scheduled maintenance based on {$template->frequency_type} schedule.\n\n" . ($template->description ?? ''),
            'estimated_cost' => null,
            'metadata' => [
                'maintenance_schedule_id' => $schedule->id,
                'template_id' => $template->id,
                'schedule_type' => 'preventive',
            ],
        ]);

        // Add tasks from template if available
        if ($template->task_templates) {
            foreach ($template->task_templates as $task) {
                $workOrder->tasks()->create([
                    'title' => $task['title'],
                    'description' => $task['description'] ?? null,
                    'estimated_minutes' => $task['estimated_minutes'] ?? null,
                    'sort_order' => $task['sort_order'] ?? 0,
                ]);
            }
        }

        // Update schedule
        $schedule->next_due_date = Carbon::parse($schedule->next_due_date)->addDays($schedule->interval_days);
        $schedule->save();

        // Notify assigned technician or department
        // ...

        return $workOrder;
    }

    /**
     * Complete a maintenance schedule (called when maintenance is done)
     */
    public static function completeSchedule(MaintenanceSchedule $schedule, bool $successful = true): void
    {
        $schedule->last_completed_date = now()->toDateString();
        $schedule->total_completed += 1;

        if (!$successful) {
            $schedule->total_skipped += 1;
        }

        $schedule->save();

        // Update asset's next_maintenance_date
        $asset = $schedule->asset;
        if ($asset) {
            $asset->last_maintenance_date = now()->toDateString();
            $asset->next_maintenance_date = $schedule->next_due_date;
            $asset->save();
        }
    }

    /**
     * Get interval from template
     */
    protected static function getIntervalFromTemplate(MaintenanceTemplate $template): int
    {
        return match ($template->frequency_type) {
            'daily' => 1,
            'weekly' => 7 * $template->frequency_interval,
            'monthly' => 30 * $template->frequency_interval,
            'quarterly' => 90 * $template->frequency_interval,
            'yearly' => 365 * $template->frequency_interval,
            default => $template->frequency_interval,
        };
    }

    /**
     * Determine priority based on asset criticality and template priority
     */
    protected static function determinePriority(Asset $asset, MaintenanceTemplate $template): string
    {
        // Asset criticality: critical = p1, high = p2, medium = p3, low = p4
        $assetPriorityMap = [
            'critical' => 'p1',
            'high' => 'p2',
            'medium' => 'p3',
            'low' => 'p4',
        ];

        $assetPriority = $assetPriorityMap[$asset->criticality] ?? 'p3';
        $templatePriority = $template->priority;

        // Use the higher priority (lower number)
        $priorityOrder = ['p1', 'p2', 'p3', 'p4'];
        $assetIndex = array_search($assetPriority, $priorityOrder);
        $templateIndex = array_search($templatePriority, $priorityOrder);

        return $assetIndex <= $templateIndex ? $assetPriority : $templatePriority;
    }

    /**
     * Generate unique work order number
     */
    protected static function generateWorkOrderNumber(): string
    {
        $prefix = 'PM';
        $year = now()->format('Y');
        $month = now()->format('m');
        $sequence = WorkOrder::whereYear('created_at', $year)->count() + 1;
        return "{$prefix}-{$year}{$month}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check for conflicts (overlapping maintenance schedules)
     */
    public static function checkConflicts(Asset $asset, array $schedules): array
    {
        $conflicts = [];
        $dates = [];

        foreach ($schedules as $schedule) {
            $dueDate = $schedule['next_due_date'];
            if (isset($dates[$dueDate])) {
                $conflicts[] = [
                    'date' => $dueDate,
                    'conflicting_schedules' => [
                        $dates[$dueDate],
                        $schedule,
                    ],
                ];
            }
            $dates[$dueDate] = $schedule;
        }

        return $conflicts;
    }

    /**
     * Resolve conflicts by rescheduling
     */
    public static function resolveConflicts(array $conflicts, int $daysOffset = 1): array
    {
        $resolved = [];

        foreach ($conflicts as $conflict) {
            $date = Carbon::parse($conflict['date']);
            $newDate = $date->copy()->addDays($daysOffset);

            // Check if new date conflicts with another schedule
            $allSchedules = MaintenanceSchedule::where('asset_id', $conflict['conflicting_schedules'][0]['asset_id'])
                ->where('status', MaintenanceScheduleStatus::ACTIVE->value)
                ->pluck('next_due_date')
                ->toArray();

            while (in_array($newDate->toDateString(), $allSchedules)) {
                $newDate->addDay();
            }

            $resolved[] = [
                'original_date' => $date->toDateString(),
                'new_date' => $newDate->toDateString(),
            ];
        }

        return $resolved;
    }

    /**
     * Check resource availability (staff, tools, etc.)
     */
    public static function checkResourceAvailability(WorkOrder $workOrder): array
    {
        $available = true;
        $issues = [];

        // Check if there's an assigned technician
        if (!$workOrder->assigned_to) {
            $available = false;
            $issues[] = 'No technician assigned.';
        }

        // Check if the technician is already overloaded
        if ($workOrder->assigned_to) {
            $pendingCount = WorkOrder::where('assigned_to', $workOrder->assigned_to)
                ->whereIn('status', [WorkOrderStatus::APPROVED->value, WorkOrderStatus::IN_PROGRESS->value])
                ->count();

            if ($pendingCount >= 5) {
                $available = false;
                $issues[] = 'Technician already has 5+ pending work orders.';
            }
        }

        // Check if asset is available (not under maintenance)
        if ($workOrder->asset_id) {
            $activeMaintenance = WorkOrder::where('asset_id', $workOrder->asset_id)
                ->whereIn('status', [WorkOrderStatus::IN_PROGRESS->value, WorkOrderStatus::ON_HOLD->value])
                ->exists();

            if ($activeMaintenance) {
                $available = false;
                $issues[] = 'Asset is already under maintenance.';
            }
        }

        return [
            'available' => $available,
            'issues' => $issues,
        ];
    }

    /**
     * Get upcoming maintenance schedule for dashboard/calendar
     */
    public static function getUpcomingSchedules(int $days = 30): Collection
    {
        return MaintenanceSchedule::where('status', MaintenanceScheduleStatus::ACTIVE->value)
            ->whereDate('next_due_date', '<=', now()->addDays($days))
            ->with(['asset', 'template'])
            ->orderBy('next_due_date')
            ->get();
    }
}
