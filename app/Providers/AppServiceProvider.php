<?php

namespace App\Providers;

use App\Enums\Icons;
use App\Enums\V1\UserType;
use App\Models\User;
use App\Models\V1\Alert;
use App\Models\V1\Asset;
use App\Models\V1\AssetAssignment;
use App\Models\V1\InventoryStock;
use App\Models\V1\InventoryTransfer;
use App\Models\V1\MaintenanceRecord;
use App\Models\V1\WorkOrder;
use App\Models\V1\WorkOrderTask;
use App\Observers\AssetDepreciationObserver;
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
use Illuminate\Support\Facades\Gate;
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
        Asset::observe(AssetDepreciationObserver::class);

        Gate::before(static function (User $user, string $ability, array $arguments): ?bool {
            $subject = $arguments[0] ?? null;
            $modelClass = is_object($subject) ? $subject::class : $subject;
            $technicianModels = [
                Alert::class,
                Asset::class,
                AssetAssignment::class,
                InventoryStock::class,
                InventoryTransfer::class,
                MaintenanceRecord::class,
                WorkOrder::class,
                WorkOrderTask::class,
            ];

            return match ($user->type) {
                UserType::ADMIN => true,
                UserType::MANAGER => ($modelClass === User::class)
                    ? in_array($ability, ['viewAny', 'view'], true)
                    : $ability !== 'forceDelete',
                UserType::TECHNICIAN => in_array($ability, ['viewAny', 'view'], true)
                    || (in_array($ability, ['create', 'update'], true)
                        && in_array($modelClass, $technicianModels, true)),
                UserType::VIEWER => in_array($ability, ['viewAny', 'view'], true),
            };
        });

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
