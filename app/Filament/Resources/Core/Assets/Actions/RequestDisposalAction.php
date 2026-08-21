<?php

namespace App\Filament\Resources\Core\Assets\Actions;

use App\Enums\Icons;
use App\Enums\V2\DisposalMethod;
use App\Models\V1\Asset;
use App\Services\V2\AssetDisposalService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Override;

class RequestDisposalAction extends Action
{
    #[Override]
    public static function make(?string $name = null): static
    {
        return parent::make($name)
            ->label('Request Disposal')
            ->icon(Icons::DELETE)
            ->color('danger')
            ->schema([
                Select::make('disposal_method')->options(DisposalMethod::class)->required(),
                Textarea::make('reason')->required(),
                TextInput::make('estimated_salvage_value')->numeric()->prefix('$'),
            ])
            ->action(function (Asset $record, array $data): void {
                AssetDisposalService::initiateDisposal(
                    $record,
                    $data['disposal_method'],
                    $data['reason'],
                    $data['estimated_salvage_value'] ?? null
                );
                Notification::make()->success()->title('Disposal request submitted')->send();
            })
            ->visible(function ($record) {
                if ($record->location_id &&
                    ! $record->assignments()->where('is_active', true)->exists() &&
                    ! in_array($record->status, ['disposed', 'retired'])) {
                    return true;
                }

                return false;
            });
    }
}
