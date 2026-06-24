<?php

namespace App\Providers;

use App\Enums\Icons;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use ToneGabes\Filament\Icons\Enums\Phosphor;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $listen = [
            \App\Events\V1\AssetStatusChanged::class => [
                \App\Listeners\LogAssetStatusChange::class,
                \App\Listeners\UpdateAssetLifecyclePhase::class,
            ],
            \App\Events\V1\StockAdjusted::class => [
                \App\Listeners\SendStockAdjustmentNotification::class,
            ],
            \App\Events\V1\ReorderPointReached::class => [
                \App\Listeners\SendLowStockAlert::class,
            ],
            \App\Events\V1\SlaBreached::class => [
                \App\Listeners\SendSlaBreachNotification::class,
            ],
            \App\Events\V1\WarrantyExpired::class => [
                \App\Listeners\NotifyWarrantyExpired::class,
            ],
            \App\Events\V1\WorkOrderCompleted::class => [
                \App\Listeners\UpdateAssetAssignmentOnWorkOrderComplete::class,
            ],
        ];

        foreach ($listen as $event => $listeners) {
            foreach ($listeners as $listener) {
                Event::listen($event, $listener);
            }
        }

        Select::configureUsing(static function (Select $select): void {
            $select->native(false);
        });

        CreateAction::configureUsing(static function (CreateAction $action): void {
            $action->icon(Icons::CREATE);
        });

        ViewAction::configureUsing(static function (ViewAction $viewAction): void {
            $viewAction->icon(Icons::VIEW);
        });

        EditAction::configureUsing(static function (EditAction $editAction): void {
            $editAction->icon(Icons::EDIT);
        });

        DeleteAction::configureUsing(static function (DeleteAction $delete): void {
            $delete->icon(Icons::DELETE);
        });

        DeleteBulkAction::configureUsing(static function (DeleteBulkAction $bulkDelete): void {
            $bulkDelete->icon(Icons::DELETE);
        });

        Section::configureUsing(static function (Section $section): void {
            $section->compact();
        });

        Toggle::configureUsing(static function (Toggle $toggle): void {
            $toggle->onIcon(Icons::ON)
                ->offIcon(Icons::OFF)
                ->onColor('success')
                ->offColor('gray');
        });

        IconColumn::configureUsing(static function (IconColumn $column): void {
            $column->trueIcon(Phosphor::SealCheckDuotone)
                ->falseIcon(Phosphor::XBold);
        });

        IconEntry::configureUsing(static function (IconEntry $column): void {
            $column->trueIcon(Phosphor::SealCheckDuotone)
                ->falseIcon(Phosphor::XBold);
        });
    }
}
