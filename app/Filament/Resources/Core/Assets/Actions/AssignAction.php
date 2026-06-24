<?php

namespace App\Filament\Resources\Core\Assets\Actions;

use App\Enums\Icons;
use App\Filament\Resources\Core\Assets\Fields\AssignableSelect;
use App\Filament\Resources\Core\Assets\Fields\AssignmentTypeSelect;
use App\Models\V1\Asset;
use App\Services\V1\AssignmentService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class AssignAction extends Action
{
    public static function make(?string $name = null): static
    {
        return parent::make($name)
            ->modalWidth('lg')
            ->label('Assign')
            ->icon(Icons::USERPLUS)
            ->color('gray')
            ->modalHeading(fn($record) => "Assign {$record->name}")
            ->schema([
                AssignmentTypeSelect::make('assignment_type'),
                AssignableSelect::make('assignable_id'),
                Textarea::make('notes'),
            ])
            ->action(function (Asset $record, array $data): void {
                try {
                    AssignmentService::assign(
                        asset: $record,
                        type: $data['assignment_type'],
                        assignableId: $data['assignable_id'],
                        conditions: ['notes' => $data['notes'] ?? null]
                    );
                    Notification::make()->success()->title('Asset assigned')->send();
                } catch (\Exception $exception) {
                    Notification::make()
                        ->title('Error')
                        ->body($exception->getMessage())
                        ->danger()
                        ->send();
                }
            })->visible(
                fn($record) =>
                $record->location_id &&
                !$record->assignments()->where('is_active', true)->exists() &&
                in_array($record->status->value, ['in_storage', 'available', 'deployed'])
            )
            ->tooltip(fn(Asset $record) => !in_array($record->status->value, ['in_storage', 'available', 'deployed'])
                ? 'Asset cannot be assigned in current status'
                : null);
    }
}
