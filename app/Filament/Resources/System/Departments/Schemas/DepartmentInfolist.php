<?php

namespace App\Filament\Resources\System\Departments\Schemas;

use App\Models\V1\Department;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class DepartmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    Section::make('Department Overview')
                        ->description('General department information and management structure.')
                        ->icon('heroicon-o-building-library')
                        ->schema([
                            TextEntry::make('name')
                                ->label('Department Name')
                                ->weight('bold'),

                            TextEntry::make('code')
                                ->label('Department Code')
                                ->badge()
                                ->color('gray'),

                            TextEntry::make('parentDepartment.name')
                                ->label('Parent Department')
                                ->placeholder('No Parent Department')
                                ->icon('heroicon-o-arrow-up-circle'),

                            TextEntry::make('headUser.name')
                                ->label('Department Head')
                                ->placeholder('Not Assigned')
                                ->icon('heroicon-o-user'),

                            //                            TextEntry::make('budget_allocation')
//                                ->label('Annual Budget')
//                                ->money('USD')
//                                ->badge()
//                                ->color('success'),
//
//                            TextEntry::make('cost_center')
//                                ->label('Cost Center')
//                                ->badge()
//                                ->color('warning'),

                            IconEntry::make('is_active')
                                ->label('Status')
                                ->boolean(),
                        ])
                        ->inlineLabel(),
                ]),
                Group::make()
                    ->schema([
                        Section::make('Department Statistics')
                            ->description('Quick overview of operational statistics.')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                TextEntry::make('assets_count')
                                    ->label('Assets')
                                    ->state(fn(Department $record) => $record->assets()->count())
                                    ->badge()
                                    ->color('primary')
                                    ->icon('heroicon-o-computer-desktop'),
                                TextEntry::make('work_orders_count')
                                    ->label('Work Orders')
                                    ->state(fn(Department $record) => $record->workOrders()->count())
                                    ->badge()
                                    ->color('warning')
                                    ->icon('heroicon-o-wrench-screwdriver'),
                                TextEntry::make('children_count')
                                    ->label('Sub-departments')
                                    ->state(fn(Department $record) => $record->children()->count())
                                    ->badge()
                                    ->color('info')
                                    ->icon('heroicon-o-squares-2x2'),
                            ])
                            ->inlineLabel(),
                    ]),
                Section::make('Sub-departments')
                    ->description('Departments operating under this department.')
                    ->icon('heroicon-o-building-office-2')
                    ->collapsible()
                    ->schema([
                        RepeatableEntry::make('children')
                            ->hiddenLabel()
                            ->table([
                                TableColumn::make('Name'),
                                TableColumn::make('Department Head'),
                            ])
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Department')
                                    ->weight('bold')
                                    ->icon('heroicon-o-building-library'),
                                TextEntry::make('headUser.name')
                                    ->label('Department Head')
                                    ->placeholder('Not Assigned')
                                    ->icon('heroicon-o-user'),
                            ])
                            ->columns(1)
                            ->columnSpanFull(),

                    ]),
                Section::make('Assets Owned by This Department')
                    ->description('Assets currently assigned to this department.')
                    ->icon('heroicon-o-computer-desktop')
                    ->collapsible()
                    ->schema([
                        RepeatableEntry::make('assets')
                            ->hiddenLabel()
                            ->table([
                                TableColumn::make('Asset Tag'),
                                TableColumn::make('Name'),
                                TableColumn::make('Status'),
                            ])
                            ->schema([
                                TextEntry::make('asset_tag')
                                    ->label('Asset Tag')
                                    ->badge()
                                    ->color('gray'),
                                TextEntry::make('name')
                                    ->label('Asset Name')
                                    ->weight('bold'),
                                TextEntry::make('status')
                                    ->badge(),
                            ]),
                    ]),
            ]);
    }
}
