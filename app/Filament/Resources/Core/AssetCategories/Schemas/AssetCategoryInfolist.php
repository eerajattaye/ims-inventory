<?php

namespace App\Filament\Resources\Core\AssetCategories\Schemas;

use App\Livewire\Category\AssetByCategory;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssetCategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    Section::make('Category Overview')
                        ->description('Core category configuration and lifecycle settings.')
                        ->icon('heroicon-o-squares-2x2')
                        ->schema([
                            TextEntry::make('name')
                                ->weight('bold'),
                            TextEntry::make('code')
                                ->badge()
                                ->color('primary')
                                ->copyable(),
                            TextEntry::make('parentCategory.name')
                                ->label('Parent Category')
                                ->placeholder('Root Category'),
                            TextEntry::make('depreciation_life_years')
                                ->label('Useful Life')
                                ->suffix(' Years')
                                ->badge()
                                ->color('warning')
                                ->icon('heroicon-o-clock'),
                            TextEntry::make('depreciation_method')
                                ->badge()
                                ->color('info')
                                ->formatStateUsing(
                                    fn ($state) => str($state)
                                        ->replace('_', ' ')
                                        ->title()
                                ),
                            IconEntry::make('is_active')
                                ->label('Active')
                                ->boolean(),
                            IconEntry::make('is_trackable')
                                ->label('Trackable')
                                ->boolean(),
                            IconEntry::make('requires_maintenance')
                                ->label('Requires Maintenance')
                                ->boolean(),
                            TextEntry::make('description')
                                ->markdown()
                                ->placeholder('No description available.')
                                ->columnSpanFull(),
                        ])
                        ->inlineLabel(),
                ]),
                Group::make()
                    ->schema([
                        Section::make('Related Information')
                            ->description('Sub-categories and associated asset types.')
                            ->icon('heroicon-o-link')
                            ->schema([
                                RepeatableEntry::make('children')
                                    ->label('Sub Categories')
                                    ->table([
                                        TableColumn::make('Name'),
                                        TableColumn::make('Code'),
                                    ])
                                    ->schema([
                                        TextEntry::make('name')
                                            ->weight('medium')
                                            ->icon('heroicon-o-folder'),
                                        TextEntry::make('code')
                                            ->badge()
                                            ->color('info'),
                                    ])->columns(2)
                                    ->columnSpanFull(),

                                RepeatableEntry::make('assetTypes')
                                    ->label('Associated Asset Types')
                                    ->table([
                                        TableColumn::make('Name'),
                                        TableColumn::make('Code'),
                                    ])
                                    ->schema([
                                        TextEntry::make('name')
                                            ->weight('medium')
                                            ->icon('heroicon-o-cube'),
                                        TextEntry::make('code')
                                            ->badge()
                                            ->color('success'),
                                    ]),
                            ]),
                    ]),

                Section::make('Asset Analytics')
                    ->description('Assets associated with this category.')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Livewire::make(
                            AssetByCategory::class,
                            static fn ($record) => ['category' => $record]
                        ),

                    ])
                    ->columnSpanFull(),
            ]);
    }
}
