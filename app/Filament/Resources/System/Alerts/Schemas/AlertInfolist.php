<?php

namespace App\Filament\Resources\System\Alerts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AlertInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Alert Details')
                    ->schema([
                        TextEntry::make('title'),
                        TextEntry::make('alert_type'),
                        TextEntry::make('severity')
                            ->badge(),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('triggered_at')
                            ->dateTime(),
                        TextEntry::make('expires_at')
                            ->dateTime(),
                        IconEntry::make('is_recurring')
                            ->boolean(),
                    ])->columns(2),

                Section::make('Message')
                    ->schema([
                        TextEntry::make('message')
                            ->html(),
                    ]),

                Section::make('Asset Information')
                    ->schema([
                        TextEntry::make('asset.name'),
                        TextEntry::make('asset.asset_tag'),
                    ])->columns(2),

                Section::make('Acknowledgment & Resolution')
                    ->schema([
                        TextEntry::make('acknowledgedBy.name')
                            ->label('Acknowledged By'),
                        TextEntry::make('acknowledged_at')
                            ->dateTime(),
                        TextEntry::make('resolvedBy.name')
                            ->label('Resolved By'),
                        TextEntry::make('resolved_at')
                            ->dateTime(),
                    ])->columns(2),

                Section::make('Additional Data')
                    ->schema([
                        KeyValueEntry::make('alert_data'),
                        KeyValueEntry::make('notification_channels'),
                    ]),
            ]);
    }
}
