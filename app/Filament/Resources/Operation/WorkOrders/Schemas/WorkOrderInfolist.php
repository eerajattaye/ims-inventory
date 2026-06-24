<?php

namespace App\Filament\Resources\Operation\WorkOrders\Schemas;

use App\Enums\Icons;
use App\Models\V1\WorkOrder;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;

class WorkOrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Work Order Overview')
                            ->description('General work order details and operational status.')
                            ->icon('heroicon-o-wrench-screwdriver')
                            ->schema([
                                TextEntry::make('work_order_number')
                                    ->label('Work Order #')
                                    ->copyable()
                                    ->badge()
                                    ->color('gray')
                                    ->icon('heroicon-o-hashtag'),
                                TextEntry::make('title')
                                    ->label('Title')
                                    ->weight(FontWeight::SemiBold),
                                TextEntry::make('type')
                                    ->label('Type')
                                    ->badge(),
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge(),
                                TextEntry::make('description')
                                    ->label('Description')
                                    ->html()
                                    ->placeholder('No description provided.')
                                    ->columnSpanFull(),
                            ])->inlineLabel(),
                        Section::make('Cost Tracking')
                            ->description('Estimated and actual operational expenses.')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                TextEntry::make('estimated_cost')
                                    ->label('Estimated Cost')
                                    ->money(config('ims.finance.currency'))
                                    ->badge()
                                    ->color('warning'),

                                TextEntry::make('actual_cost')
                                    ->label('Actual Cost')
                                    ->money(config('ims.finance.currency'))
                                    ->badge()
                                    ->color('success'),
                            ])->inlineLabel(),
                        Section::make('SLA Performance')
                            ->description('Service-level agreement response and resolution tracking.')
                            ->icon('heroicon-o-shield-check')
                            ->inlineLabel()
                            ->schema([
                                TextEntry::make('sla_response_by')
                                    ->label('Response Deadline')
                                    ->dateTime(config('ims.dateTimeFormat'))
                                    ->icon('heroicon-o-bolt'),
                                TextEntry::make('sla_resolve_by')
                                    ->label('Resolution Deadline')
                                    ->dateTime(config('ims.dateTimeFormat'))
                                    ->icon('heroicon-o-clock'),
                                TextEntry::make('is_sla_met')
                                    ->label('SLA Compliance')
                                    ->badge()
                                    ->getStateUsing(
                                        fn(WorkOrder $record): string =>
                                        $record->isSlaMet() ? 'Met' : 'Breached'
                                    )
                                    ->color(
                                        fn(string $state): string =>
                                        $state === 'Met'
                                        ? 'success'
                                        : 'danger'
                                    )
                                    ->icon(
                                        fn(string $state): string =>
                                        $state === 'Met'
                                        ? 'heroicon-o-check-circle'
                                        : 'heroicon-o-x-circle'
                                    ),
                            ]),

                    ]),
                Group::make()
                    ->schema([
                        Section::make('Assignment & Scheduling')
                            ->description('Assigned personnel, related asset, and scheduling information.')
                            ->icon('heroicon-o-user-group')
                            ->schema([
                                TextEntry::make('asset.name')
                                    ->label('Related Asset')
                                    ->placeholder('No Asset Linked'),
                                TextEntry::make('location.name')
                                    ->label('Location')
                                    ->placeholder('No Location Assigned'),
                                TextEntry::make('assignedToUser.name')
                                    ->label('Assigned Technician')
                                    ->placeholder('Unassigned'),
                                TextEntry::make('requestedByUser.name')
                                    ->label('Requested By')
                                    ->placeholder('Unknown'),
                                TextEntry::make('submitted_at')
                                    ->label('Submitted At')
                                    ->dateTime(config('ims.dateTimeFormat')),
                                TextEntry::make('approved_at')
                                    ->label('Approved At')
                                    ->dateTime(config('ims.dateTimeFormat'))
                                    ->placeholder('Pending Approval'),
                                TextEntry::make('started_at')
                                    ->label('Started At')
                                    ->dateTime(config('ims.dateTimeFormat'))
                                    ->placeholder('Not Started'),
                                TextEntry::make('completed_at')
                                    ->label('Completed At')
                                    ->dateTime(config('ims.dateTimeFormat'))
                                    ->placeholder('Not Completed'),
                                TextEntry::make('due_at')
                                    ->label('Due Date')
                                    ->dateTime(config('ims.dateTimeFormat')),
                            ])->inlineLabel(),
                    ]),

                Section::make('Task Execution')
                    ->description('Work order task breakdown and technician progress.')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->collapsible()
                    ->schema([
                        RepeatableEntry::make('tasks')
                            ->table([
                                TableColumn::make('Task'),
                                TableColumn::make('Status'),
                                TableColumn::make('Assigned Technician'),
                                TableColumn::make('Started At'),
                                TableColumn::make('Completed At'),
                                TableColumn::make('Actions'),
                            ])
                            ->schema([
                                TextEntry::make('title')
                                    ->label('Task')
                                    ->weight(FontWeight::SemiBold),
                                TextEntry::make('status')->badge(),
                                TextEntry::make('assignedToUser.name')
                                    ->label('Assigned Technician')
                                    ->placeholder('Unassigned')
                                    ->icon(Icons::USER),
                                TextEntry::make('started_at')
                                    ->label('Started At')
                                    ->dateTime(config('ims.dateTimeFormat'))
                                    ->placeholder('Not Started'),
                                TextEntry::make('completed_at')
                                    ->label('Completed At')
                                    ->dateTime(config('ims.dateTimeFormat'))
                                    ->placeholder('Pending Completion'),
                            ])->hiddenLabel(),
                    ])->columnSpanFull()
            ]);
    }
}
