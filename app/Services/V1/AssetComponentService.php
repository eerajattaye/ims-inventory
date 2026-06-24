<?php

namespace App\Services\V1;

use App\Enums\V1\AssetComponentStatus;
use App\Models\V1\AssetComponent;

class AssetComponentService
{
    public static function markReplace(AssetComponent $component, int $replacementComponentId): void
    {
        $oldStatus = $component->status->value;
        $component->status = AssetComponentStatus::REPLACED;
        $component->save();

        $newComponent = AssetComponent::find($replacementComponentId);
        if ($newComponent) {
            $newComponent->status = AssetComponentStatus::OPERATIONAL;
            $newComponent->install_date = now();
            $newComponent->save();
        }
    }

    public static function markFailed(AssetComponent $component): void
    {
        $component->status = AssetComponentStatus::FAILED;
        $component->save();
    }
}