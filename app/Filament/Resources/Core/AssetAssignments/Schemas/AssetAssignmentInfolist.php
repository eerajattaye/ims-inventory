<?php

namespace App\Filament\Resources\Core\AssetAssignments\Schemas;

use App\Enums\Icons;
use App\Filament\Resources\Core\Assets\AssetResource;
use App\Filament\Resources\System\Users\UserResource;
use App\Models\User;
use App\Models\V1\Department;
use App\Models\V1\Location;
use App\Models\V1\WorkOrder;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssetAssignmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    Section::make('Assignment Overview')
                        ->description('Core asset assignment and ownership information.')
                        ->icon('heroicon-o-arrow-right-circle')
                        ->schema([
                            TextEntry::make('asset.name')
                                ->label('Assigned Asset')
                                ->weight('semibold')
                                ->placeholder('No Asset')
                                ->url(fn ($record): string => AssetResource::getUrl('view', ['record' => $record->asset])),

                            TextEntry::make('asset.asset_tag')
                                ->label('Asset Tag')
                                ->copyable()
                                ->badge()
                                ->color('info')
                                ->placeholder('N/A'),

                            TextEntry::make('assignment_type')
                                ->label('Assignment Type')
                                ->badge(),

                            TextEntry::make('assigned_entity')
                                ->label('Assigned To')
                                ->state(function ($record) {
                                    return match ($record->assignable_type) {
                                        User::class,
                                        Department::class,
                                        Location::class => $record->assignable?->name,
                                        WorkOrder::class => $record->assignable?->work_order_number,
                                        default => 'N/A',
                                    };
                                })
                                ->badge()
                                ->color('primary')
                                ->icon(Icons::USER),

                            TextEntry::make('is_active')
                                ->label('Assignment Status')
                                ->badge()
                                ->state(fn ($record) => $record->is_active ? 'Active' : 'Inactive')
                                ->color(fn ($state) => $state === 'Active'
                                    ? 'success'
                                    : 'danger'),
                        ])
                        ->inlineLabel(),
                    Section::make('Assignment Conditions')
                        ->description('Conditions, responsibilities, and assignment constraints.')
                        ->icon('heroicon-o-document-check')
                        ->collapsible()
                        ->schema([
                            KeyValueEntry::make('assignment_conditions')
                                ->label('Conditions')
                                ->columnSpanFull(),
                        ]),
                ]),
                Group::make()->schema([
                    Section::make('Assignment Timeline')
                        ->description('Assignment lifecycle and return tracking.')
                        ->icon('heroicon-o-calendar-days')
                        ->schema([
                            TextEntry::make('assigned_at')
                                ->label('Assigned At')
                                ->dateTime(config('ims.dateTimeFormat')),

                            TextEntry::make('returned_at')
                                ->label('Returned At')
                                ->dateTime(config('ims.dateTimeFormat'))
                                ->placeholder('Not Returned')
                                ->color(fn ($state) => blank($state)
                                    ? 'warning'
                                    : 'success')
                                ->icon('heroicon-o-arrow-uturn-left'),

                            TextEntry::make('assignment_duration')
                                ->label('Assignment Duration')
                                ->state(function ($record) {
                                    if (! $record->assigned_at) {
                                        return 'N/A';
                                    }
                                    $endDate = $record->returned_at ?? now();

                                    return $record->assigned_at->diffForHumans($endDate, true);
                                })
                                ->badge()
                                ->color('info'),
                        ])
                        ->inlineLabel(),
                    Section::make('Administrative Information')
                        ->description('Assignment ownership and operational control.')
                        ->icon(Icons::SHIELDCHECK)
                        ->schema([
                            TextEntry::make('assignedByUser.name')
                                ->label('Assigned By')
                                ->placeholder('System / Unknown')
                                ->url(fn ($record): string => $record->assignedByUser ? UserResource::getUrl('view', ['record' => $record->assignedByUser]) : '')
                                ->icon(Icons::LINK),

                            TextEntry::make('created_at')
                                ->label('Created At')
                                ->dateTime()
                                ->since(),

                            TextEntry::make('updated_at')
                                ->label('Last Updated')
                                ->dateTime()
                                ->since(),
                        ])
                        ->inlineLabel(),
                    Section::make('Additional Notes')
                        ->description('Operational notes and assignment remarks.')
                        ->icon('heroicon-o-document-text')
                        ->collapsible()
                        ->schema([
                            TextEntry::make('notes')
                                ->markdown()
                                ->placeholder('No notes available.')
                                ->columnSpanFull(),
                        ]),
                ]),
            ]);
    }
}
