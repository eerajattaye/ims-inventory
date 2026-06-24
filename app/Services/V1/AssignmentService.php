<?php

namespace App\Services\V1;

use App\Enums\V1\AssetStatus;
use App\Enums\V1\AssignmentType;

use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\AssetAssignment;
use App\Models\V1\Department;
use App\Models\V1\Location;
use App\Models\V1\WorkOrder;
use Exception;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Throwable;

class AssignmentService
{
    /**
     * Assign an asset to a compatible entity.
     * @throws Exception
     * @throws Throwable
     */
    public static function assign(
        Asset $asset,
        AssignmentType $type,
        string $assignableId,
        array $conditions = [],
        ?User $assignedBy = null
    ): AssetAssignment {

        $assignedBy ??= auth()->user();

        // Check if asset already has an active assignment
        self::validateAssignment($asset, $type, $assignableId);

        // Map assignment type to full model class
        $assignableType = self::resolveAssignableType($type);
        // Deactivate any previous assignment (safety)
        //  $asset->assignments()->where('is_active', true)->update([
        //     'is_active' => false,
        //     'returned_at' => now(),
        // ]);

        $allowedStatuses = ['in_storage', 'available', 'deployed'];
        if (!in_array($asset->status->value, $allowedStatuses)) {
            throw new Exception("Asset status '{$asset->status->getLabel()}' does not allow assignment.");
        }

        return DB::transaction(static function () use ($asset, $type, $assignableType, $assignableId, $conditions) {
            // Create new polymorphic assignment
            /** @var AssetAssignment $assignment */
            $assignment = $asset->assignments()->create([
                'assignment_type' => $type->value,
                'assignable_id' => $assignableId,
                'assignable_type' => $type->value,
                'assigned_at' => now(),
                'assignment_conditions' => $conditions,
                'is_active' => true,
            ]);

            // Update asset status to 'in_use' if it was 'in_storage'
            if ($asset->status === AssetStatus::IN_STORAGE) {
                $asset->update([
                    'status' => AssetStatus::IN_USE
                ]);
            }

            // Log lifecycle event
            $assignableName = $assignment->assignable->name ?? 'Unknown';
            AssetLifecycleService::logAssignment(
                asset: $asset,
                assignmentType: $type->value,
                assignableName: $assignableName,
                assignedBy: auth()->user()?->name ?? 'System',
                eventData: $conditions
            );

            //            event(new AssetAssigned($assignment));

            return $assignment;
        });

        // 8. Dispatch event
    }

    /**
     * Return an asset from its current assignment
     * @throws Throwable
     */
    public function return(
        AssetAssignment $assigned,
        ?string $reason = null,
        ?User $returnedBy = null
    ): void {
        $returnedBy ??= auth()->user();
        DB::transaction(static function () use ($assigned, $reason) {
            // 1. Update assignment status
            $assigned->update([
                'returned_at' => now(),
                'is_active' => false,
            ]);

            // 2. Update asset status back to 'in_storage'
            $asset = $assigned->asset;
            if ($asset->status === AssetStatus::IN_USE->value) {
                $asset->update(['status' => AssetStatus::IN_STORAGE]);
            }

            // 3. Log lifecycle event
            AssetLifecycleService::logReturn(
                asset: $asset,
                assignmentType: $assigned->assignment_type->value,
                assignableName: $assigned->assignable->name ?? 'Unknown',
                reason: $reason
            );

            // 4. Notify admins via database notification
            if ($adminUser = auth()->user()) {
                Notification::make()
                    ->title('Asset returned')
                    ->icon(Heroicon::OutlinedComputerDesktop)
                    ->body("{$asset->name} was returned by {$adminUser->name}")
                    ->sendToDatabase($adminUser);
            }
        });
    }

    /**
     * @throws Exception
     */
    protected static function validateAssignment(Asset $asset, AssignmentType $type, string $assignableId): void
    {
        if ($asset->assignments()->where('is_active', true)->exists()) {
            $current = $asset->activeAssignment;
            throw new Exception("Asset already assigned to {$current?->assignable?->name}.");
        }

        if ($asset->status !== AssetStatus::IN_STORAGE) {
            throw new Exception("Asset must be in storage. Current: {$asset->status->getLabel()}");
        }

        $assignableType = self::resolveAssignableType($type);
        if (!$assignableType::find($assignableId)) {
            throw new Exception("Assignable {$type->value} not found.");
        }
    }

    protected static function resolveAssignableType(AssignmentType $type): string
    {
        return match ($type) {
            AssignmentType::USER => User::class,
            AssignmentType::DEPARTMENT => Department::class,
            AssignmentType::LOCATION => Location::class,
            AssignmentType::WORK_ORDER => WorkOrder::class,
            default => throw new Exception("Invalid assignment type"),
        };
    }
}
