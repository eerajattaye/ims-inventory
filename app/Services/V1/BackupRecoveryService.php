<?php

namespace App\Services\V1;

use App\Models\V1\Asset;
use App\Models\V1\BackupSchedule;
use App\Models\V1\BackupJob;
use App\Models\V1\RecoveryTest;
use App\Models\V1\DisasterRecoveryPlan;
use App\Enums\V1\BackupJobStatus;
use App\Enums\V1\RecoveryTestStatus;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;

class BackupRecoveryService
{
    /**
     * Create a backup schedule for an asset
     */
    public static function createSchedule(
        Asset $asset,
        string $name,
        string $type,
        string $frequency,
        ?string $customCron = null,
        ?string $scheduledTime = '02:00:00',
        ?string $retentionPolicy = '30_days',
        ?int $customRetentionDays = null
    ): BackupSchedule {
        return BackupSchedule::create([
            'asset_id' => $asset->id,
            'name' => $name,
            'type' => $type,
            'frequency' => $frequency,
            'custom_cron' => $customCron,
            'scheduled_time' => $scheduledTime,
            'status' => 'active',
            'retention_policy' => $retentionPolicy,
            'custom_retention_days' => $customRetentionDays,
        ]);
    }

    /**
     * Log a backup job (manual or automated)
     */
    public static function logBackupJob(
        BackupSchedule $schedule,
        Asset $asset,
        string $status,
        ?int $sizeBytes = null,
        ?string $filePath = null,
        ?string $errorMessage = null
    ): BackupJob {
        $job = BackupJob::create([
            'schedule_id' => $schedule->id,
            'asset_id' => $asset->id,
            'started_at' => now(),
            'status' => $status,
            'size_bytes' => $sizeBytes,
            'file_path' => $filePath,
            'error_message' => $errorMessage,
        ]);

        if ($status === 'completed') {
            $job->completed_at = now();
            $job->save();
        }

        return $job;
    }

    /**
     * Verify a backup job
     */
    public static function verifyBackup(BackupJob $job, string $hash, ?string $notes = null): void
    {
        $job->verification_hash = $hash;
        $job->is_verified = true;
        $job->verified_at = now();
        $job->notes = $notes;
        $job->save();

        // Notify if verification passed
        Notification::make()
            ->title('Backup Verified')
            ->body("Backup for {$job->asset->name} has been verified successfully.")
            ->sendToDatabase($job->asset->assignedToUser ?? auth()->user());
    }

    /**
     * Create a recovery test
     */
    public static function createRecoveryTest(
        Asset $asset,
        string $name,
        ?BackupJob $backupJob = null,
        ?bool $isScheduled = false,
        ?string $scheduledAt = null
    ): RecoveryTest {
        return RecoveryTest::create([
            'asset_id' => $asset->id,
            'backup_job_id' => $backupJob?->id,
            'name' => $name,
            'status' => 'pending',
            'is_scheduled' => $isScheduled,
            'scheduled_at' => $scheduledAt,
        ]);
    }

    /**
     * Execute recovery test
     */
    public static function executeRecoveryTest(
        RecoveryTest $test,
        User $tester,
        string $status,
        ?int $recoveryTimeSeconds = null,
        ?string $findings = null,
        ?string $issuesIdentified = null,
        ?string $recommendations = null
    ): void {
        $test->status = $status;
        $test->tested_by = $tester->id;
        $test->tested_at = now();
        $test->recovery_time_seconds = $recoveryTimeSeconds;
        $test->findings = $findings;
        $test->issues_identified = $issuesIdentified;
        $test->recommendations = $recommendations;
        $test->save();

        // Update RTO/RPO if provided
        if ($status === 'successful' && $recoveryTimeSeconds) {
            $plan = DisasterRecoveryPlan::where('asset_id', $test->asset_id)
                ->where('status', 'approved')
                ->first();
            if ($plan) {
                $plan->last_tested_at = now();
                $plan->save();
            }
        }

        // Notification for failure
        if ($status === 'failed') {
            Notification::make()
                ->danger()
                ->title('Recovery Test Failed')
                ->body("Recovery test for {$test->asset->name} failed. Issues: {$issuesIdentified}")
                ->sendToDatabase($test->asset->assignedToUser ?? auth()->user());
        }
    }

    /**
     * Create a disaster recovery plan
     */
    public static function createDrPlan(
        Asset $asset,
        string $name,
        ?array $recoveryInstructions = null,
        ?array $contactRoster = null,
        ?int $rtoMinutes = 60,
        ?int $rpoMinutes = 15,
        ?string $version = '1.0'
    ): DisasterRecoveryPlan {
        return DisasterRecoveryPlan::create([
            'asset_id' => $asset->id,
            'name' => $name,
            'version' => $version,
            'recovery_instructions' => $recoveryInstructions,
            'contact_roster' => $contactRoster,
            'rto_minutes' => $rtoMinutes,
            'rpo_minutes' => $rpoMinutes,
            'status' => 'draft',
        ]);
    }

    /**
     * Check for failed backups
     */
    public static function checkFailedBackups(): void
    {
        $failed = BackupJob::where('status', 'failed')
            ->whereDate('created_at', '>=', now()->subDays(1))
            ->with(['asset', 'schedule'])
            ->get();

        foreach ($failed as $job) {
            Notification::make()
                ->danger()
                ->title('Backup Failed')
                ->body("Backup for {$job->asset->name} failed. Error: {$job->error_message}")
                ->sendToDatabase($job->asset->assignedToUser ?? auth()->user());

            Log::warning('Backup failed', [
                'asset_id' => $job->asset_id,
                'schedule_id' => $job->schedule_id,
                'error' => $job->error_message,
            ]);
        }
    }

    /**
     * Check for upcoming recovery tests
     */
    public static function checkScheduledRecoveryTests(): void
    {
        $upcoming = RecoveryTest::where('is_scheduled', true)
            ->where('status', 'pending')
            ->whereDate('scheduled_at', '<=', now()->addDays(3))
            ->with(['asset'])
            ->get();

        foreach ($upcoming as $test) {
            Notification::make()
                ->warning()
                ->title('Recovery Test Scheduled')
                ->body("Recovery test for {$test->asset->name} is scheduled for {$test->scheduled_at}.")
                ->sendToDatabase($test->asset->assignedToUser ?? auth()->user());
        }
    }

    /**
     * Get backup health status for an asset
     */
    public static function getBackupHealth(Asset $asset): array
    {
        $schedule = BackupSchedule::where('asset_id', $asset->id)
            ->where('status', 'active')
            ->first();

        if (!$schedule) {
            return [
                'status' => 'no_backup',
                'message' => 'No backup schedule configured for this asset.',
                'color' => 'secondary',
            ];
        }

        $lastJob = BackupJob::where('schedule_id', $schedule->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$lastJob) {
            return [
                'status' => 'never_backed_up',
                'message' => 'No backup jobs have been run yet.',
                'color' => 'warning',
            ];
        }

        if ($lastJob->isFailed()) {
            return [
                'status' => 'failed',
                'message' => 'Last backup failed: ' . $lastJob->error_message,
                'color' => 'danger',
            ];
        }

        $daysSince = $lastJob->created_at->diffInDays(now());
        $scheduleInterval = match($schedule->frequency) {
            'daily' => 1,
            'weekly' => 7,
            'monthly' => 30,
            default => 1,
        };

        if ($daysSince > $scheduleInterval * 2) {
            return [
                'status' => 'stale',
                'message' => "Last backup was {$daysSince} days ago.",
                'color' => 'warning',
            ];
        }

        return [
            'status' => 'healthy',
            'message' => 'Backup is up to date.',
            'color' => 'success',
        ];
    }

    /**
     * Get RTO/RPO compliance status
     */
    public static function getComplianceStatus(Asset $asset): array
    {
        $plan = DisasterRecoveryPlan::where('asset_id', $asset->id)
            ->where('status', 'approved')
            ->first();

        if (!$plan) {
            return [
                'compliant' => false,
                'message' => 'No approved DR plan exists.',
            ];
        }

        $lastTest = RecoveryTest::where('asset_id', $asset->id)
            ->orderBy('tested_at', 'desc')
            ->first();

        if (!$lastTest || !$lastTest->isSuccessful()) {
            return [
                'compliant' => false,
                'message' => 'No successful recovery test on record.',
            ];
        }

        $rtoMet = $lastTest->recovery_time_seconds / 60 <= $plan->rto_minutes;
        $recentTest = $lastTest->tested_at->diffInMonths(now()) <= 6;

        return [
            'compliant' => $rtoMet && $recentTest,
            'rto_met' => $rtoMet,
            'recent_test' => $recentTest,
            'message' => $rtoMet && $recentTest ? 'Compliant' : 'Not compliant',
        ];
    }
}
