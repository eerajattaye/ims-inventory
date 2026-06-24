<?php

namespace App\Filament\Resources\Core\Assets\Pages;

use BackedEnum;
use App\Enums\Icons;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Pages\ManageRelatedRecords;
use App\Filament\Resources\Core\Assets\AssetResource;
use App\Filament\Resources\System\Users\UserResource;

class AssetLifeCycleEvent extends ManageRelatedRecords
{
    protected static string $resource = AssetResource::class;

    protected static string $relationship = 'lifecycleEvents';

    protected static string|BackedEnum|null $navigationIcon = Icons::CALENDAR;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('event_type')
            ->columns([
                TextColumn::make('event_type')->label('Event Type')->badge(),
                TextColumn::make('from_status')->badge()->label('From Status'),
                TextColumn::make('to_status')->badge()->label('To Status'),
                TextColumn::make('from_phase')->badge()->label('From Phase'),
                TextColumn::make('to_phase')->badge()->label('To Phase'),
                TextColumn::make('description'),
                TextColumn::make('performedByUser.name')
                    ->url(fn($record) => UserResource::getUrl('view', ['record' => $record->performedByUser]))
                    ->icon(Icons::USER)
                    ->badge()
                    ->color('gray')
                    ->label('Perform By'),
                TextColumn::make('created_at')->dateTime(config('ims.dateTimeFormat'))
            ]);
    }
}
