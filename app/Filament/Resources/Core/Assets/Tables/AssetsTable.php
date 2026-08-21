<?php

namespace App\Filament\Resources\Core\Assets\Tables;

use App\Enums\Icons;
use App\Enums\V1\AssetStatus;
use App\Filament\Resources\Core\Assets\Actions\AssignAction;
use App\Filament\Resources\Core\Assets\Actions\ChangeStatusAction;
use App\Filament\Resources\Core\Assets\Actions\RequestDisposalAction;
use App\Filament\Resources\Core\Assets\Actions\RequestTransferAction;
use App\Filament\Resources\Core\Assets\Actions\UpdateDepreciationAction;
use App\Models\User;
use App\Models\V1\Department;
use App\Models\V1\Location;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AssetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns(static::getTableColumns())
            ->filters([
                SelectFilter::make('status')
                    ->options(AssetStatus::class),
                SelectFilter::make('asset_type_id')
                    ->label('Asset Type')
                    ->relationship('assetType', 'name', fn ($query) => $query->where('is_active', true))
                    ->searchable(),
                SelectFilter::make('location_id')
                    ->label('Location')
                    ->relationship('location', 'name', fn ($query) => $query->where('is_active', true))
                    ->searchable(),
                TernaryFilter::make('is_active')->label('Active'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make()
                        ->visible(fn ($record): bool => ! $record->assignments()->where('is_active', true)->exists())
                        ->tooltip(
                            fn ($record): ?string => $record->assignments()->where('is_active', true)->exists()
                                ? 'Cannot edit while asset is assigned. Please return the asset first.'
                                : null
                        ),
                    AssignAction::make('assign'),
                    ChangeStatusAction::make('change_status'),
                    UpdateDepreciationAction::make('update_depreciation'),
                    RequestTransferAction::make('request_transfer'),
                    RequestDisposalAction::make('request_disposal'),
                    //                    Action::make('download_qr')
                    //                        ->label('Download (PNG)')
                    //                        ->icon('heroicon-o-arrow-down-tray')
                    //                        ->action(function ($record) {
                    //                            // Generate high-resolution clean PNG for printing
                    //                            $image = QrCode::format('png')
                    //                                ->size(350)
                    //                                ->margin(2)
                    //                                ->generate($record->asset_tag);
                    //                            // Dynamic filename: e.g., asset-sm-26-it.png
                    //                            $filename = 'asset-' . Str::slug($record->asset_tag) . '.png';
                    //                            return response()->streamDownload(function () use ($image) {
                    //                                echo $image;
                    //                            }, $filename, ['Content-Type' => 'image/png']);
                    //                        }),
                    //                    Action::make('preview_qr')
                    //                        ->label('View QR')
                    //                        ->icon('heroicon-o-eye')
                    //                        ->modalHeading('Asset QR Preview')
                    //                        ->modalSubmitAction(false)
                    //                        ->modalCancelActionLabel('Close')
                    //                        ->modalWidth('lg')
                    //                        ->modalContent(fn($record) => view('filament.tables.asset.column.qr-code-column', ['record' => $record])),
                ]),
            ])
            ->toolbarActions([]);
    }

    public static function getTableColumns(): array
    {
        return [
            // ── Asset Tag ──
            TextColumn::make('asset_tag')
                ->label('Asset Tag')
                ->searchable()
                ->sortable()
                ->copyable()
                ->weight('font-bold')
                ->icon('heroicon-o-tag')
                ->iconColor('primary')
                ->tooltip('Click to copy')
                ->wrap(),

            // ── Name ──
            TextColumn::make('name')
                ->label('Asset Name')
                ->searchable()
                ->sortable()
                ->limit(40)
                ->tooltip(fn ($record) => $record->name)
                ->description(fn ($record) => $record->description ? Str::limit($record->description, 60) : null)
                ->wrap()
                ->description(fn ($record) => $record->vendor?->name),

            // ── Type ──
            TextColumn::make('assetType.name')
                ->label('Type')
                ->sortable()
                ->searchable()
                ->badge()
                ->color('gray')
                ->icon('heroicon-o-cube'),

            // ── Category ──
            TextColumn::make('category.name')
                ->label('Category')
                ->sortable()
                ->searchable()
                ->badge()
                ->color('gray'),

            // ── Status ──
            TextColumn::make('status')
                ->label('Status')
                ->badge()
//                ->color(fn($state) => match ($state->value ?? $state) {
//                    'draft' => 'gray',
//                    'ordered' => 'warning',
//                    'received' => 'info',
//                    'in_storage' => 'primary',
//                    'deployed' => 'success',
//                    'in_use' => 'success',
//                    'maintenance' => 'warning',
//                    'retired' => 'danger',
//                    default => 'gray',
//                })
                ->icon(fn ($state) => match ($state->value ?? $state) {
                    'draft' => 'heroicon-o-pencil',
                    'ordered' => 'heroicon-o-shopping-cart',
                    'received' => 'heroicon-o-inbox-arrow-down',
                    'in_storage' => 'heroicon-o-archive-box',
                    'deployed' => 'heroicon-o-rocket-launch',
                    'in_use' => 'heroicon-o-check-circle',
                    'maintenance' => 'heroicon-o-wrench-screwdriver',
                    'retired' => 'heroicon-o-archive-box-x-mark',
                    default => 'heroicon-o-question-mark-circle',
                })
                ->sortable(),

            // ── Assigned To ──
            TextColumn::make('assigned_to')
                ->label('Assigned To')
                ->state(function ($record) {
                    $assignment = $record->assignments()
                        ->where('is_active', true)
                        ->first();
                    if (! $assignment || ! $assignment->assignable) {
                        return '—';
                    }
                    $assignable = $assignment->assignable;

                    return match (true) {
                        $assignable instanceof User => $assignable->name,
                        $assignable instanceof Department => $assignable->name,
                        $assignable instanceof Location => $assignable->name,
                        default => 'Unknown',
                    };
                })
                ->icon(function ($record) {
                    $assignable = $record->activeAssignment?->assignable;

                    return match (true) {
                        $assignable instanceof User => 'heroicon-o-user',
                        $assignable instanceof Department => 'heroicon-o-building-office',
                        $assignable instanceof Location => 'heroicon-o-map-pin',
                        default => null,
                    };
                })
                ->iconColor(fn ($record) => match (true) {
                    $record->activeAssignment?->assignable instanceof User => 'success',
                    $record->activeAssignment?->assignable instanceof Department => 'info',
                    $record->activeAssignment?->assignable instanceof Location => 'warning',
                    default => 'gray',
                })
                ->searchable(query: fn ($query, $search) => $query->whereHas('assignments.assignable', fn ($q) => $q->where('name', 'like', "%{$search}%")))
                ->sortable(query: fn ($query) => $query->leftJoin('asset_assignments', 'assets.id', '=', 'asset_assignments.asset_id')
                    ->where('asset_assignments.is_active', true)
                    ->orderByRaw("CASE
            WHEN asset_assignments.assignable_type = ? THEN (SELECT name FROM users WHERE id = asset_assignments.assignable_id)
            WHEN asset_assignments.assignable_type = ? THEN (SELECT name FROM departments WHERE id = asset_assignments.assignable_id)
            WHEN asset_assignments.assignable_type = ? THEN (SELECT name FROM locations WHERE id = asset_assignments.assignable_id)
            ELSE '' END",
                        [User::class, Department::class, Location::class]
                    ))
                ->placeholder('Unassigned')
                ->tooltip(fn ($record) => $record->activeAssignment?->assignable_type ? 'Type: '.class_basename($record->activeAssignment->assignable_type) : null),

            // ── Location ──
            TextColumn::make('location.name')
                ->label('Location')
                ->sortable()
                ->searchable()
                ->icon('heroicon-o-map-pin')
                ->iconColor('warning')
                ->placeholder('No location'),

            // ── Warranty ──
            TextColumn::make('activeWarranty')
                ->label('Warranty')
                ->state(fn ($record) => $record->activeWarranty ? 'Active' : 'Expired')
                ->badge()
                ->color(fn ($state) => $state === 'Active' ? 'success' : 'danger')
                ->icon(fn ($state) => $state === 'Active' ? 'heroicon-o-shield-check' : 'heroicon-o-shield-exclamation')
                ->tooltip(fn ($record) => $record->activeWarranty?->end_date ? 'Expires: '.$record->activeWarranty->end_date->format('Y-m-d') : null),

            // ── Components ──
            TextColumn::make('components_count')
                ->label('Components')
                ->counts('components')
                ->badge()
                ->color('primary')
                ->icon('heroicon-o-cpu-chip')
                ->tooltip(fn ($record) => $record->components->pluck('name')->join(', ') ?: 'No components')
                ->alignCenter(),

            // ── Accessories ──
            TextColumn::make('accessories_count')
                ->label('Accessories')
                ->counts('accessories')
                ->badge()
                ->color('info')
                ->icon('heroicon-o-paper-clip')
                ->tooltip(fn ($record) => $record->accessories->pluck('name')->join(', ') ?: 'No accessories')
                ->alignCenter(),

            // ── Current Value ──
            TextColumn::make('current_value')
                ->label('Book Value')
                ->money(config('ims.finance.currency', 'USD'))
                ->sortable()
                ->alignment('right')
                ->color(fn ($state) => $state > 0 ? 'success' : 'danger')
                ->icon('heroicon-o-currency-dollar')
                ->summarize([
                    Sum::make()
                        ->money(config('ims.finance.currency', 'USD'))
                        ->label('Total Value'),
                ]),

            // ── Purchase Date ──
            TextColumn::make('purchase_date')
                ->label('Purchased')
                ->date('M j, Y')
                ->sortable()
                ->icon('heroicon-o-calendar')
                ->tooltip(fn ($record) => $record->purchase_date?->diffForHumans()),

            // ── Active Status ──
            IconColumn::make('is_active')
                ->label('Active')
                ->boolean()
                ->trueIcon('heroicon-o-check-circle')
                ->falseIcon('heroicon-o-x-circle')
                ->trueColor('success')
                ->falseColor('danger')
                ->alignCenter()
                ->tooltip(fn ($record) => $record->is_active ? 'Active in system' : 'Inactive / Archived'),

            // ── Last Updated ──
            TextColumn::make('updated_at')
                ->label('Updated')
                ->since()
                ->dateTimeTooltip()
                ->toggleable(isToggledHiddenByDefault: true)
                ->sortable(),
            //            TextColumn::make('asset_tag')
            //                ->searchable()
            //                ->sortable(),
            //            TextColumn::make('name')
            //                ->searchable()
            //                ->sortable(),
            //            TextColumn::make('assetType.name')
            //                ->label('Type')
            //                ->sortable(),
            //            TextColumn::make('category.name')
            //                ->label('Category')
            //                ->sortable(),
            //            TextColumn::make('status')->badge(),
            //            TextColumn::make('assigned_to')
            //                ->label('Assigned To')
            //                ->state(function ($record) {
            //                    $assignment = $record->assignments()
            //                        ->where('is_active', true)
            //                        ->first();
            //                    if (!$assignment || !$assignment->assignable) {
            //                        return '—';
            //                    }
            //                    $assignable = $assignment->assignable;
            //                    return match (true) {
            //                        $assignable instanceof User => $assignable->name,
            //                        $assignable instanceof Department => $assignable->name,
            //                        $assignable instanceof Location => $assignable->name,
            //                        default => 'Unknown',
            //                    };
            //                })
            //                ->icon(function ($record) {
            //                    $assignable = $record->activeAssignment?->assignable;
            //                    return match (true) {
            //                        $assignable instanceof \App\Models\User => Icons::USER,
            //                        $assignable instanceof \App\Models\V1\Department => Icons::DEPARTMENT,
            //                        $assignable instanceof \App\Models\V1\Location => Icons::LOCATION,
            //                        default => null,
            //                    };
            //                }),
            //            TextColumn::make('location.name')->label('Location'),
            //            TextColumn::make('activeWarranty')
            //                ->label('Warranty')
            //                ->state(fn($record) => $record->activeWarranty ? 'Active' : '-')
            //                ->badge()
            //                ->color(fn($state) => $state === 'Active' ? 'success' : 'danger'),
            //
            //            TextColumn::make('components_count')
            //                ->label(fn() => new HtmlString(Blade::render('<x-filament::icon-button tooltip="Component" icon="phosphor-' . \App\Enums\Icons::ASSET_COMPONENT->value . '"/>')))
            //                ->counts('components')
            //                ->badge()
            //                ->color('primary'),
            //            TextColumn::make('accessories_count')
            //                ->label(fn() => new HtmlString(Blade::render('<x-filament::icon-button tooltip="Accessory" icon="phosphor-' . \App\Enums\Icons::ASSET_ACCESSORY->value . '" />')))
            //                ->counts('accessories')
            //                ->badge()
            //                ->color('info'),
            //
            //            TextColumn::make('current_value')
            //                ->money(config('ims.finance.currency'))
            //                ->sortable(),
            //            TextColumn::make('purchase_date')
            //                ->date()
            //                ->sortable(),
            //            IconColumn::make('is_active')
            //                ->label('Is Active')
            //                ->boolean(),
            //            TextColumn::make('updated_at')
            //                ->since()
            //                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
