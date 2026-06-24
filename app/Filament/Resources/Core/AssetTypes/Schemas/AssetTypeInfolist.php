<?php

namespace App\Filament\Resources\Core\AssetTypes\Schemas;

use App\Enums\Icons;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\EmptyState;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use ToneGabes\Filament\Icons\Enums\Phosphor;

class AssetTypeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Asset Type Overview')
                            ->description('Core asset type identity and lifecycle configuration.')
                            ->icon(Icons::ASSET_TYPE)
                            ->schema([
                                TextEntry::make('name')
                                    ->weight('semibold'),
                                TextEntry::make('code')
                                    ->badge()
                                    ->copyable()
                                    ->color('primary'),
                                TextEntry::make('category.name')
                                    ->label('Category')
                                    ->badge()
                                    ->color('gray')
                                    ->icon(Icons::ASSET_CATEGORY),
                                IconEntry::make('is_active')
                                    ->label('Active')
                                    ->boolean(),
                                TextEntry::make('description')
                                    ->markdown()
                                    ->placeholder('No description available.')
                                    ->columnSpanFull(),
                            ])->inlineLabel(),

                        Section::make('Manufacturer Information')
                            ->description('Hardware manufacturer and product identification.')
                            ->icon(Icons::OFFICE)
                            ->schema([
                                TextEntry::make('manufacturer')
                                    ->placeholder('N/A'),
                                TextEntry::make('model')
                                    ->placeholder('N/A'),
                                TextEntry::make('model_number')
                                    ->badge()
                                    ->color('gray')
                                    ->copyable()
                                    ->placeholder('N/A'),
                                TextEntry::make('part_number')
                                    ->badge()
                                    ->color('warning')
                                    ->copyable()
                                    ->placeholder('N/A'),
                                TextEntry::make('sku')
                                    ->badge()
                                    ->color('success')
                                    ->copyable()
                                    ->placeholder('N/A'),
                            ])->inlineLabel(),

                        Section::make('Financial Defaults')
                            ->description('Default financial and lifecycle values.')
                            ->icon(Icons::MONEY)
                            ->schema([
                                TextEntry::make('default_purchase_cost')
                                    ->money(config('ims.finance.currency')),
                                TextEntry::make('default_salvage_value')
                                    ->money(config('ims.finance.currency')),
                                TextEntry::make('default_warranty_months')
                                    ->suffix(' Months'),
                                TextEntry::make('default_lifecycle_months')
                                    ->suffix(' Months'),
                                TextEntry::make('default_maintenance_interval_days')
                                    ->suffix(' Days'),
                            ])->inlineLabel(),
                        Section::make('Technical Schemas')
                            ->description('Schema definitions for related asset structures.')
                            ->icon(Icons::TERMINAL)
                            ->collapsible()
                            ->schema([
                                EmptyState::make('No Technical schemas')
                                    ->icon(Icons::TERMINAL)
                                    ->contained(false)
                                    ->hidden(fn($record) => $record->component_schema || $record->accessory_schema || $record->network_schema),
                                Group::make()
                                    ->schema([
                                        KeyValueEntry::make('component_schema')
                                            ->label('Component Schema'),
                                        KeyValueEntry::make('accessory_schema')
                                            ->label('Accessory Schema'),
                                        KeyValueEntry::make('network_schema')
                                            ->label('Network Schema'),
                                    ])->visible(fn($record) => $record->component_schema || $record->accessory_schema || $record->network_schema),
                            ]),
                    ]),

                Group::make()
                    ->schema([
                        Section::make('Specifications')
                            ->description('Technical specifications and capabilities.')
                            ->icon(Icons::CPU)
                            ->collapsible()
                            ->schema([
                                EmptyState::make('No Specifications')
                                    ->icon(Icons::CPU)
                                    ->contained(false)
                                    ->hidden(fn($record) => $record->specifications),

                                KeyValueEntry::make('specifications')
                                    ->hiddenLabel()
                                    ->visible(fn($record) => $record->specifications),
                            ]),

                        Section::make('Default Attributes')
                            ->description('Automatically applied asset attributes.')
                            ->icon(Icons::SLIDER_HORIZONTAL)
                            ->collapsible()
                            ->schema([
                                EmptyState::make('No Specifications')
                                    ->icon(Icons::SLIDER_HORIZONTAL)
                                    ->contained(false)
                                    ->hidden(fn($record) => $record->default_attributes),
                                KeyValueEntry::make('default_attributes')
                                    ->hiddenLabel()
                                    ->visible(fn($record) => $record->default_attributes),
                            ]),

                        Section::make('Power & Environmental')
                            ->description('Infrastructure and compliance requirements.')
                            ->icon('heroicon-o-bolt')
                            ->schema([
                                EmptyState::make('No Specifications')
                                    ->icon('heroicon-o-bolt')
                                    ->contained(false)
                                    ->hidden(fn($record) => $record->power_requirements || $record->environmental_requirements || $record->compliance_class),
                                KeyValueEntry::make('power_requirements')
                                    ->label('Power Requirements')
                                    ->visible(fn($record) => $record->power_requirements),
                                KeyValueEntry::make('environmental_requirements')
                                    ->label('Environmental Requirements')
                                    ->visible(fn($record) => $record->environmental_requirements),
                                TextEntry::make('compliance_class')
                                    ->badge()
                                    ->color('info')
                                    ->placeholder('Not Defined')
                                    ->visible(fn($record) => $record->compliance_class),
                            ]),

                        Section::make('Assets of This Type')
                            ->description('Assets currently using this asset type.')
                            ->icon('heroicon-o-server-stack')
                            ->collapsible()
                            ->schema([
                                EmptyState::make('No Specifications')
                                    ->icon('heroicon-o-server-stack')
                                    ->contained(false)
                                    ->visible(fn($record) => empty($record->assets)),
                                RepeatableEntry::make('assets')
                                    ->hiddenLabel()
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Asset Tag'),
                                        RepeatableEntry\TableColumn::make('Name'),
                                        RepeatableEntry\TableColumn::make('Status'),
                                    ])
                                    ->schema([
                                        TextEntry::make('asset_tag')
                                            ->badge()
                                            ->copyable()
                                            ->icon(Phosphor::QrCodeDuotone),
                                        TextEntry::make('name')->weight(FontWeight::Medium),
                                        TextEntry::make('status')->badge(),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
