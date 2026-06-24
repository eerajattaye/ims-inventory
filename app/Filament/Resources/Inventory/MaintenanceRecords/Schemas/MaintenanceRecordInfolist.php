<?php

namespace App\Filament\Resources\Inventory\MaintenanceRecords\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class MaintenanceRecordInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    Section::make('Maintenance Overview')
                        ->description('Core maintenance activity and operational status.')
                        ->icon('heroicon-o-wrench-screwdriver')
                        ->schema([
                            TextEntry::make('asset.name')
                                ->label('Asset')
                                ->weight('bold')
                                ->placeholder('No Asset'),

                            TextEntry::make('asset.asset_tag')
                                ->label('Asset Tag')
                                ->copyable()
                                ->badge()
                                ->color('info'),

                            TextEntry::make('workOrder.work_order_number')
                                ->label('Work Order')
                                ->badge()
                                ->color('warning')
                                ->placeholder('No Work Order'),

                            TextEntry::make('type')->badge(),
                            TextEntry::make('status')->badge(),
                            TextEntry::make('description')
                                ->markdown()
                                ->columnSpanFull()
                                ->placeholder('No description provided.'),
                        ])->inlineLabel(),
                    Section::make('Financial Summary')
                        ->description('Maintenance expenses and replacement costs.')
                        ->icon('heroicon-o-currency-dollar')
                        ->schema([
                            TextEntry::make('total_cost')
                                ->money(config('ims.finance.currency'))
                                ->size(TextSize::Large)
                                ->weight('bold')
                                ->color('success'),
                            KeyValueEntry::make('costs')
                                ->label('Cost Breakdown'),
                        ]),
                    Section::make('Checklist Results')
                        ->description('Verification checklist and inspection outcomes.')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->collapsible()
                        ->schema([
                            KeyValueEntry::make('checklist_results')
                                ->label('Checklist')
                        ->hiddenLabel(),
                        ]),

                    Section::make('Attachments & References')
                        ->description('External files, documents, and maintenance references.')
                        ->icon('heroicon-o-paper-clip')
                        ->collapsible()
                        ->schema([
                            KeyValueEntry::make('attachments')
                                ->label('Attachments')
                                ->hiddenLabel(),
                        ]),
                ]),
                Group::make()->schema([
                    Section::make('Personnel & Vendor')
                        ->description('Maintenance ownership and external support.')
                        ->icon('heroicon-o-users')
                        ->schema([
                            TextEntry::make('performedByUser.name')
                                ->label('Performed By')
                                ->placeholder('Unassigned'),
                            TextEntry::make('vendor.name')
                                ->label('Vendor')
                                ->icon('heroicon-o-building-office')
                                ->placeholder('Internal Maintenance'),
                        ])->columns(2),
                    Section::make('Scheduling & Timeline')
                        ->description('Maintenance execution and downtime tracking.')
                        ->icon('heroicon-o-calendar-days')
                        ->schema([
                            TextEntry::make('scheduled_at')
                                ->dateTime(),
                            TextEntry::make('started_at')
                                ->dateTime(),
                            TextEntry::make('completed_at')
                                ->dateTime(),
                            TextEntry::make('downtime_minutes')
                                ->label('Downtime')
                                ->suffix(' min')
                                ->badge()
                                ->color(fn($state) => $state > 0
                                    ? 'danger'
                                    : 'success'),
                            TextEntry::make('next_maintenance_date')
                                ->date()
                                ->badge()
                                ->color('info'),

                            TextEntry::make('maintenance_duration')
                                ->label('Duration')
                                ->state(function ($record) {
                                    if (!$record->started_at || !$record->completed_at) {
                                        return 'In Progress';
                                    }
                                    return $record->started_at
                                        ->diffForHumans($record->completed_at, true);
                                })
                                ->badge()
                                ->color('warning'),
                        ])->columns(3),
                    Section::make('Technical Findings')
                        ->description('Inspection notes, identified issues, and corrective actions.')
                        ->icon('heroicon-o-cpu-chip')
                        ->schema([
                            TextEntry::make('findings')
                                ->markdown()
                                ->placeholder('No findings documented.'),
                            TextEntry::make('actions_taken')
                                ->markdown()
                                ->placeholder('No corrective actions documented.'),
                        ])->columns(2),
                    Section::make('Replaced Parts')
                        ->description('Hardware and components replaced during maintenance.')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->collapsible()
                        ->schema([

                            RepeatableEntry::make('parts_replaced')
                                ->hiddenLabel()
                                ->contained(false)
                                ->schema([
                                    TextEntry::make('part_name')
                                        ->weight('medium')
                                        ->icon('heroicon-o-wrench'),
                                    TextEntry::make('part_number')
                                        ->badge()
                                        ->color('gray'),
                                    TextEntry::make('quantity')
                                        ->badge()
                                        ->color('info'),
                                    TextEntry::make('cost')
                                        ->money(config('ims.finance.currency'))
                                        ->color('success'),
                                ])->columns(4),
                        ]),
                ]),
            ]);
    }
}
