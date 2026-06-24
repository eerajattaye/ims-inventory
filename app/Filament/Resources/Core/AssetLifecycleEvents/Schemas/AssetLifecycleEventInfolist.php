<?php

namespace App\Filament\Resources\Core\AssetLifecycleEvents\Schemas;

use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\KeyValueEntry;

class AssetLifecycleEventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event Information')
                    ->schema([
                        TextEntry::make('event_at')->dateTime(),
                        TextEntry::make('event_type')->badge(),
                        TextEntry::make('asset.name'),
                        TextEntry::make('description'),
                    ])->columns(2)
                    ->inlineLabel(),

                Section::make('Status/Phase Change')
                    ->schema([
                        TextEntry::make('from_status')->badge(),
                        TextEntry::make('to_status')->badge(),
                        TextEntry::make('from_phase')->badge(),
                        TextEntry::make('to_phase')->badge(),
                    ])->columns(2)
                    ->inlineLabel(),

                Section::make('Performed By')
                    ->schema([
                        TextEntry::make('performed_by_name')->label('Performed By'),
                        TextEntry::make('work_order_id')->label('Work Order'),
                        TextEntry::make('approval_id')->label('Approval'),
                    ])->columns(2)
                    ->inlineLabel(),

                Section::make('Event Data')
                    ->schema([
                        KeyValueEntry::make('event_data')
                            ->hiddenLabel(),
                    ]),
            ])->columns(1);
    }
}
