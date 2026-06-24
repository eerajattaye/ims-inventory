<?php

namespace App\Filament\Resources\Core\Assets\Schemas;

use App\Enums\Icons;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\View\View;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\FontWeight;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;

class AssetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Asset Overview')
                    ->description('Core asset identification and operational status.')
                    ->icon('heroicon-o-cpu-chip')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Asset Name')
                            ->size(TextSize::Large)
                            ->weight(FontWeight::Bold)
                            ->icon('heroicon-o-server')
                            ->iconColor('primary'),

                        TextEntry::make('assetType.name')
                            ->label('Asset Type')
                            ->badge()
                            ->color('primary')
                            ->icon('heroicon-o-cube'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->icon(fn($state) => match ($state->value ?? $state) {
                                'draft' => 'heroicon-o-pencil',
                                'ordered' => 'heroicon-o-shopping-cart',
                                'received' => 'heroicon-o-inbox-arrow-down',
                                'in_storage' => 'heroicon-o-archive-box',
                                'deployed' => 'heroicon-o-rocket-launch',
                                'in_use' => 'heroicon-o-check-circle',
                                'maintenance' => 'heroicon-o-wrench-screwdriver',
                                'retired' => 'heroicon-o-archive-box-x-mark',
                                default => 'heroicon-o-question-mark-circle',
                            }),

                        TextEntry::make('asset_tag')
                            ->label('Asset Tag / Barcode')
                            ->copyable()
                            ->icon('heroicon-o-qr-code')
                            ->iconColor('success')
                            ->weight(FontWeight::SemiBold)
                            ->fontFamily('mono')
                            ->formatStateUsing(fn($record): \Illuminate\Contracts\View\View => view(
                                'filament.tables.asset.column.qr-code-column',
                                ['record' => $record],
                            ))
                            ->tooltip('Click to copy tag'),

                        TextEntry::make('description')
                            ->label('Description')
                            ->html()
                            ->placeholder('No description provided.')
                            ->columnSpanFull()
                            ->prose()
                            ->markdown()
                            ->limitList(3),
                    ])
                    ->columns(2),

                Section::make('Location & Assignment')
                    ->description('Physical placement and organizational assignment.')
                    ->icon('heroicon-o-map-pin')
                    ->schema([
                        TextEntry::make('location.name')
                            ->label('Current Location')
                            ->icon('heroicon-o-map-pin')
                            ->iconColor('warning')
                            ->placeholder('No location assigned'),

                        TextEntry::make('rack.name')
                            ->label('Rack')
                            ->placeholder('Not rack mounted')
                            ->icon('heroicon-o-server-stack')
                            ->iconColor('gray'),

                        TextEntry::make('rack_position')
                            ->label('Rack Position')
                            ->placeholder('N/A')
                            ->badge()
                            ->color('gray')
                            ->visible(fn($record) => filled($record->rack_position)),

                        TextEntry::make('assignedUser.name')
                            ->label('Assigned User')
                            ->placeholder('Unassigned')
                            ->icon('heroicon-o-user')
                            ->iconColor('success')
                            ->url(fn($record) => $record->assignedUser ? route('filament.admin.resources.users.view', $record->assignedUser) : null)
                            ->openUrlInNewTab(),

                        TextEntry::make('assignedDepartment.name')
                            ->label('Assigned Department')
                            ->placeholder('No department')
                            ->icon('heroicon-o-building-office')
                            ->iconColor('info')
                            ->url(fn($record) => $record->assignedDepartment ? route('filament.admin.resources.departments.view', $record->assignedDepartment) : null)
                            ->openUrlInNewTab(),

                        TextEntry::make('activeAssignment.assigned_at')
                            ->label('Assigned Since')
                            ->dateTime('M j, Y')
                            ->placeholder('—')
                            ->icon('heroicon-o-clock')
                            ->visible(fn($record) => $record->activeAssignment !== null),
                    ])
                    ->columns(2),

                Section::make('Financial Information')
                    ->description('Asset valuation and depreciation details.')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        TextEntry::make('purchase_cost')
                            ->label('Purchase Cost')
                            ->money(config('ims.finance.currency', 'USD'))
                            ->icon('heroicon-o-shopping-cart')
                            ->iconColor('primary'),

                        TextEntry::make('current_value')
                            ->label('Current Book Value')
                            ->money(config('ims.finance.currency', 'USD'))
                            ->icon('heroicon-o-currency-dollar')
                            ->iconColor(fn($state) => $state > 0 ? 'success' : 'danger')
                            ->weight(FontWeight::SemiBold),

                        TextEntry::make('salvage_value')
                            ->label('Salvage Value')
                            ->money(config('ims.finance.currency', 'USD'))
                            ->icon('heroicon-o-arrow-down-circle')
                            ->iconColor('warning'),

                        TextEntry::make('depreciation_method')
                            ->label('Depreciation Method')
                            ->badge()
                            ->formatStateUsing(fn($state) => str($state)->headline())
                            ->icon('heroicon-o-chart-bar'),

                        TextEntry::make('useful_life_months')
                            ->label('Useful Life')
                            ->suffix(' months')
                            ->icon('heroicon-o-clock')
                            ->formatStateUsing(fn($state) => $state ? $state . ' (' . round($state / 12, 1) . ' years)' : '—'),

                        TextEntry::make('accumulated_depreciation')
                            ->label('Accumulated Depreciation')
                            ->money(config('ims.finance.currency', 'USD'))
                            ->icon(Heroicon::OutlinedArrowTrendingDown)
                            ->iconColor('danger'),

                        TextEntry::make('depreciation_percentage')
                            ->label('Depreciation Progress')
                            ->state(fn($record) => $record->purchase_cost > 0
                                ? round((($record->purchase_cost - $record->current_value) / $record->purchase_cost) * 100, 1) . '%'
                                : '0%')
                            ->badge()
                            ->color(fn($state) => (float)str_replace('%', '', $state) >= 80 ? 'danger' : ((float)str_replace('%', '', $state) >= 50 ? 'warning' : 'success'))
                            ->icon('heroicon-o-chart-pie'),
                    ])
                    ->columns(3),

                Section::make('Lifecycle Dates')
                    ->description('Important operational and warranty dates.')
                    ->icon('heroicon-o-calendar-days')
                    ->schema([
                        TextEntry::make('purchase_date')
                            ->label('Purchase Date')
                            ->date('M j, Y')
                            ->icon('heroicon-o-shopping-cart')
                            ->tooltip(fn($record) => $record->purchase_date?->diffForHumans()),

                        TextEntry::make('deployment_date')
                            ->label('Deployment Date')
                            ->date('M j, Y')
                            ->icon('heroicon-o-rocket-launch')
                            ->placeholder('Not deployed')
                            ->tooltip(fn($record) => $record->deployment_date?->diffForHumans()),

                        TextEntry::make('end_of_life_date')
                            ->label('End of Life')
                            ->date('M j, Y')
                            ->placeholder('Not defined')
                            ->icon('heroicon-o-clock')
                            ->badge()
                            ->color(fn($record) => $record->end_of_life_date && $record->end_of_life_date->isPast() ? 'danger' : 'gray'),

                        TextEntry::make('activeWarranty.start_date')
                            ->label('Warranty Start')
                            ->date('M j, Y')
                            ->icon('heroicon-o-shield-check')
                            ->placeholder('No warranty')
                            ->visible(fn($record) => $record->activeWarranty !== null),

                        TextEntry::make('activeWarranty.end_date')
                            ->label('Warranty End')
                            ->date('M j, Y')
                            ->icon('heroicon-o-shield-exclamation')
                            ->placeholder('No warranty')
                            ->badge()
                            ->color(fn($record) => $record->activeWarranty?->end_date && $record->activeWarranty->end_date->isPast() ? 'danger' : 'success')
                            ->visible(fn($record) => $record->activeWarranty !== null),

                        TextEntry::make('warranty_status')
                            ->label('Warranty Status')
                            ->state(fn($record) => match (true) {
                                !$record->activeWarranty => 'No Warranty',
                                $record->activeWarranty->end_date->isPast() => 'Expired',
                                $record->activeWarranty->end_date->diffInDays(now()) <= 30 => 'Expiring Soon',
                                default => 'Active',
                            })
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'Active' => 'success',
                                'Expiring Soon' => 'warning',
                                'Expired' => 'danger',
                                'No Warranty' => 'gray',
                            })
                            ->icon(fn($state) => match ($state) {
                                'Active' => 'heroicon-o-shield-check',
                                'Expiring Soon' => 'heroicon-o-shield-exclamation',
                                'Expired' => 'heroicon-o-shield-x-mark',
                                'No Warranty' => 'heroicon-o-shield',
                            })
                            ->visible(fn($record) => $record->activeWarranty !== null),
                    ])
                    ->columns(3),

                Section::make('Maintenance Information')
                    ->description('Scheduled and historical maintenance tracking.')
                    ->icon('heroicon-o-wrench-screwdriver')
                    ->schema([
                        TextEntry::make('last_maintenance_date')
                            ->label('Last Maintenance')
                            ->date('M j, Y')
                            ->placeholder('No maintenance recorded')
                            ->icon('heroicon-o-wrench')
                            ->badge()
                            ->color(fn($record) => $record->last_maintenance_date && $record->last_maintenance_date->diffInDays(now()) > 180 ? 'warning' : 'success'),

                        TextEntry::make('next_maintenance_date')
                            ->label('Next Maintenance Due')
                            ->date('M j, Y')
                            ->placeholder('Not scheduled')
                            ->icon('heroicon-o-calendar')
                            ->badge()
                            ->color(fn($record) => match (true) {
                                !$record->next_maintenance_date => 'gray',
                                $record->next_maintenance_date->isPast() => 'danger',
                                $record->next_maintenance_date->diffInDays(now()) <= 7 => 'warning',
                                default => 'success',
                            }),

                        TextEntry::make('maintenance_interval_days')
                            ->label('Maintenance Interval')
                            ->suffix(' days')
                            ->icon('heroicon-o-arrow-path')
                            ->formatStateUsing(fn($state) => $state ? $state . ' (' . round($state / 30, 1) . ' months)' : '—'),

                        TextEntry::make('maintenance_overdue')
                            ->label('Maintenance Status')
                            ->state(fn($record) => match (true) {
                                !$record->next_maintenance_date => 'Not Scheduled',
                                $record->next_maintenance_date->isPast() => 'Overdue by ' . $record->next_maintenance_date->diffInDays(now()) . ' days',
                                $record->next_maintenance_date->diffInDays(now()) <= 7 => 'Due in ' . $record->next_maintenance_date->diffInDays(now()) . ' days',
                                default => 'Upcoming',
                            })
                            ->badge()
                            ->color(fn($state) => match (true) {
                                str_contains($state, 'Overdue') => 'danger',
                                str_contains($state, 'Due in') => 'warning',
                                $state === 'Not Scheduled' => 'gray',
                                default => 'success',
                            })
                            ->icon(fn($state) => match (true) {
                                str_contains($state, 'Overdue') => 'heroicon-o-exclamation-triangle',
                                str_contains($state, 'Due in') => 'heroicon-o-clock',
                                $state === 'Not Scheduled' => 'heroicon-o-minus-circle',
                                default => 'heroicon-o-check-circle',
                            }),
                    ])
                    ->columns(2),


                Section::make('Tags & Classification')
                    ->description('Asset tags and classification labels.')
                    ->icon('heroicon-o-tag')
                    ->schema([
                        TextEntry::make('tags.name')
                            ->label('Tags')
                            ->badge()
                            ->separator(',')
                            ->placeholder('No tags assigned')
                            ->icon('heroicon-o-tag')
                            ->formatStateUsing(fn($state) => is_array($state) ? implode(', ', $state) : $state),

                        TextEntry::make('category.name')
                            ->label('Category')
                            ->badge()
                            ->icon('heroicon-o-folder')
                            ->placeholder('Uncategorized'),

                        TextEntry::make('ownership')
                            ->label('Ownership')
                            ->badge()
                            ->color('info')
//                            ->formatStateUsing(fn($state) => str($state)->headline())
                            ->icon('heroicon-o-shield-check'),

                        TextEntry::make('lifecycle_phase')
                            ->label('Lifecycle Phase')
                            ->badge()
                            ->color('primary')
//                            ->formatStateUsing(fn($state) => str($state)->headline())
                            ->icon('heroicon-o-arrow-path'),
                    ])
                    ->columns(2),

//                Section::make('Asset Overview')
//                    ->description('Core asset identification and operational status.')
//                    ->icon(Icons::ASSET)
//                    ->inlineLabel()
//                    ->schema([
//                        TextEntry::make('name')
//                            ->label('Asset Name')
//                            ->size(TextSize::Medium)
//                            ->weight(FontWeight::SemiBold),
//                        TextEntry::make('assetType.name')
//                            ->label('Asset Type')
//                            ->badge()
//                            ->color('primary')
//                            ->icon(Icons::ASSET_TYPE),
//                        TextEntry::make('status')
//                            ->label('Status')
//                            ->badge(),
//                        TextEntry::make('asset_tag')
//                            ->label('Tag / Barcode')
//                            ->formatStateUsing(fn($record): View => view(
//                                'filament.tables.asset.column.qr-code-column',
//                                ['record' => $record],
//                            ))->tooltip(fn($state) => $state),
//                        TextEntry::make('description')
//                            ->label('Description')
//                            ->html()
//                            ->placeholder('No description provided.')
//                            ->columnSpanFull(),
//                    ]),
//
//                Section::make('Location & Assignment')
//                    ->description('Physical placement and organizational assignment.')
//                    ->icon(Icons::LOCATION)
//                    ->inlineLabel()
//                    ->schema([
//                        TextEntry::make('location.name')
//                            ->label('Location')
//                            ->icon(Icons::LOCATION),
//                        TextEntry::make('rack.name')
//                            ->label('Rack')
//                            ->placeholder('Not Rack Mounted')
//                            ->icon('heroicon-o-server-stack'),
//
//                        TextEntry::make('rack_position')
//                            ->label('Rack Position')
//                            ->placeholder('N/A')
//                            ->badge()
//                            ->color('gray'),
//                        TextEntry::make('assignedUser.name')
//                            ->label('Assigned User')
//                            ->placeholder('Unassigned')
//                            ->icon('heroicon-o-user'),
//                        TextEntry::make('assignedDepartment.name')
//                            ->label('Assigned Department')
//                            ->placeholder('No Department')
//                            ->icon(Icons::DEPARTMENT),
//                    ]),
//
//                Section::make('Financial Information')
//                    ->description('Asset valuation and depreciation details.')
//                    ->icon(Icons::MONEY)
//                    ->inlineLabel()
//                    ->schema([
//                        TextEntry::make('purchase_cost')
//                            ->label('Purchase Cost')
//                            ->money(config('ims.finance.currency')),
//                        TextEntry::make('current_value')
//                            ->label('Current Value')
//                            ->money(config('ims.finance.currency')),
//                        TextEntry::make('salvage_value')
//                            ->label('Salvage Value')
//                            ->money(config('ims.finance.currency')),
//                        TextEntry::make('depreciation_method')
//                            ->label('Depreciation Method')
//                            ->badge()
//                            ->formatStateUsing(fn($state) => str($state)->headline()),
//                        TextEntry::make('useful_life_months')
//                            ->label('Useful Life')
//                            ->suffix(' Months'),
//                        TextEntry::make('accumulated_depreciation')
//                            ->label('Accumulated Depreciation')
//                            ->money(config('ims.finance.currency')),
//                    ]),
//
//                Section::make('Lifecycle Dates')
//                    ->description('Important operational and warranty dates.')
//                    ->icon(Icons::CALENDAR)
//                    ->inlineLabel()
//                    ->schema([
//                        TextEntry::make('purchase_date')
//                            ->label('Purchase Date')
//                            ->date(),
//                        TextEntry::make('deployment_date')
//                            ->label('Deployment Date')
//                            ->date(),
//                        TextEntry::make('end_of_life_date')
//                            ->label('End of Life')
//                            ->date()
//                            ->placeholder('Not Defined'),
//                        TextEntry::make('activeWarranty.start_date')
//                            ->label('Warranty Start')
//                            ->date(),
//                        TextEntry::make('activeWarranty.end_date')
//                            ->label('Warranty End')
//                            ->date(),
//                    ]),
//                Section::make('Maintenance Information')
//                    ->description('Scheduled and historical maintenance tracking.')
//                    ->icon(Icons::WRENCH)
//                    ->inlineLabel()
//                    ->schema([
//                        TextEntry::make('last_maintenance_date')
//                            ->label('Last Maintenance')
//                            ->date()
//                            ->placeholder('No Maintenance Recorded'),
//                        TextEntry::make('next_maintenance_date')
//                            ->label('Next Maintenance')
//                            ->date()
//                            ->placeholder('Not Scheduled'),
//                        TextEntry::make('maintenance_interval_days')
//                            ->label('Maintenance Interval')
//                            ->suffix(' Days'),
//                    ]),
//
//                Section::make('Tags & Classification')
//                    ->description('Asset tags and classification labels.')
//                    ->icon(Icons::TAG)
//                    ->schema([
//                        TextEntry::make('tags.name')
//                            ->label('Tags')
//                            ->badge()
//                            ->separator(',')
//                            ->placeholder('No Tags Assigned'),
//                    ]),
            ]);
    }
}
