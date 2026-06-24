<?php

namespace App\Services\V2;

use App\Enums\V1\AssetStatus;
use App\Enums\V1\LifecyclePhase;
use App\Enums\V2\DisposalStatus;
use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V2\DisposalRequest;
use App\Services\V1\AssetLifecycleService;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDF;

// assume you have a PDF package

class AssetDisposalService
{
    /**
     * Initiate a disposal request
     */
    public static function initiateDisposal(
        Asset $asset,
        string $disposalMethod,
        string $reason,
        ?float $estimatedSalvageValue = null,
        ?array $approvalChain = null
    ): DisposalRequest {
        // Calculate financial impact
        $bookValue = $asset->current_value ?? $asset->purchase_cost ?? 0;
        $accumulatedDepreciation = $asset->accumulated_depreciation ?? 0;
        $gainLoss = ($estimatedSalvageValue ?? 0) - $bookValue;

        $request = DisposalRequest::create([
            'asset_id' => $asset->id,
            'disposal_method' => $disposalMethod,
            'reason' => $reason,
            'estimated_salvage_value' => $estimatedSalvageValue,
            'financial_impact' => [
                'book_value' => $bookValue,
                'accumulated_depreciation' => $accumulatedDepreciation,
                'estimated_gain_loss' => $gainLoss,
            ],
            'requested_by' => auth()->id(),
            'status' => DisposalStatus::PENDING->value,
            'approval_chain' => $approvalChain,
        ]);

        // Change asset status to 'pending_disposal' (you may need to add this to AssetStatus enum)
        $asset->status = 'pending_disposal';
        $asset->save();

        // Notify approvers (send database notification)
        // ... implement notification logic

        return $request;
    }

    /**
     * Approve a disposal request
     */
    public static function approve(DisposalRequest $request, User $approver, ?string $notes = null): void
    {
        if (!$request->isPending()) {
            throw new \Exception('Only pending requests can be approved.');
        }

        $request->status = DisposalStatus::APPROVED->value;
        $request->approved_by = $approver->id;
        $request->approved_at = now();
        $request->approval_notes = $notes;
        $request->save();

        // Notify requester
        Notification::make()
            ->title('Disposal Request Approved')
            ->body("Your disposal request for asset {$request->asset->name} has been approved.")
            ->sendToDatabase($request->requestedBy);
    }

    /**
     * Reject a disposal request
     */
    public static function reject(DisposalRequest $request, User $rejector, string $reason): void
    {
        if (!$request->isPending()) {
            throw new \Exception('Only pending requests can be rejected.');
        }

        $request->status = DisposalStatus::REJECTED->value;
        $request->approval_notes = $reason;
        $request->save();

        // Revert asset status
        $asset = $request->asset;
        $asset->status = AssetStatus::IN_STORAGE->value; // or previous status
        $asset->save();

        Notification::make()
            ->title('Disposal Request Rejected')
            ->body("Your disposal request for asset {$asset->name} was rejected. Reason: {$reason}")
            ->sendToDatabase($request->requestedBy);
    }

    /**
     * Complete disposal (execute the actual disposal)
     */
    public static function complete(
        DisposalRequest $request,
        User $completer,
        ?float $actualRealizedValue = null,
        ?float $disposalCost = null,
        ?bool $dataSanitized = false,
        ?string $sanitizationMethod = null,
        ?string $certificatePath = null,
        ?string $environmentalComplianceNumber = null
    ): void {
        if (!$request->isApproved()) {
            throw new \Exception('Only approved requests can be completed.');
        }

        DB::transaction(function () use ($request, $completer, $actualRealizedValue, $disposalCost, $dataSanitized, $sanitizationMethod, $certificatePath, $environmentalComplianceNumber): void {
            // Update disposal request
            $request->status = DisposalStatus::COMPLETED->value;
            $request->actual_realized_value = $actualRealizedValue;
            $request->disposal_cost = $disposalCost;
            $request->data_sanitized = $dataSanitized;
            $request->data_sanitization_method = $sanitizationMethod;
            $request->certificate_of_destruction = $certificatePath;
            $request->environmental_compliance_number = $environmentalComplianceNumber;
            $request->completed_by = $completer->id;
            $request->completed_at = now();
            $request->save();

            // Update asset status to 'disposed'
            $asset = $request->asset;
            $asset->status = AssetStatus::DISPOSED->value;
            $asset->lifecycle_phase = LifecyclePhase::DISPOSAL->value;
            $asset->is_active = false;
            $asset->save();

            // Record lifecycle event
            AssetLifecycleService::logEvent(
                asset: $asset,
                eventType: 'disposal',
                fromStatus: $asset->getOriginal('status'),
                toStatus: AssetStatus::DISPOSED->value,
                description: "Asset disposed via {$request->disposal_method}",
                eventData: [
                    'disposal_request_id' => $request->id,
                    'method' => $request->disposal_method,
                    'realized_value' => $actualRealizedValue,
                    'cost' => $disposalCost,
                ]
            );

            // Notify requester and admins
            // ...
        });
    }

    /**
     * Generate Certificate of Destruction (PDF)
     */
    public static function generateCertificate(DisposalRequest $request): string
    {
        $pdf = PDF::loadView('pdf.disposal-certificate', [
            'request' => $request,
            'asset' => $request->asset,
            'company' => config('app.name'),
            'date' => now(),
        ]);

        $path = "disposal-certificates/certificate-{$request->id}.pdf";
        Storage::put($path, $pdf->output());

        return $path;
    }
}
