<?php

namespace App\Filament\Resources\System\SlaDefinitions;

use App\Filament\Resources\System\SlaDefinitions\Pages\CreateSlaDefinition;
use App\Filament\Resources\System\SlaDefinitions\Pages\EditSlaDefinition;
use App\Filament\Resources\System\SlaDefinitions\Pages\ListSlaDefinitions;
use App\Filament\Resources\System\SlaDefinitions\Pages\ViewSlaDefinition;
use App\Models\V1\SlaDefinition;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class SlaDefinitionResource extends Resource
{
    protected static ?string $model = SlaDefinition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('SLA Definition')->schema([
                TextInput::make('name')->required()->maxLength(255),
                Select::make('applicable_to')->options([
                    'asset' => 'Asset',
                    'work_order' => 'Work Order',
                    'service' => 'Service',
                ])->required(),
                Select::make('criticality')->options([
                    'critical' => 'Critical',
                    'high' => 'High',
                    'medium' => 'Medium',
                    'low' => 'Low',
                ])->required(),
                TextInput::make('response_time_minutes')->numeric()->integer()->minValue(1)->required()->suffix('minutes'),
                TextInput::make('resolution_time_minutes')->numeric()->integer()->minValue(1)->required()->suffix('minutes'),
                TextInput::make('uptime_percentage_target')->numeric()->integer()->minValue(0)->maxValue(100)->suffix('%'),
                Toggle::make('is_active')->default(true)->required(),
            ])->columns(2),
            Section::make('Escalation and notification rules')->schema([
                KeyValue::make('escalation_rules')->keyLabel('Trigger')->valueLabel('Action'),
                KeyValue::make('notification_rules')->keyLabel('Event')->valueLabel('Recipients / channel'),
                KeyValue::make('penalty_terms')->keyLabel('Condition')->valueLabel('Term'),
            ])->columns(3),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('SLA Definition')->schema([
                TextEntry::make('name')->weight('bold'),
                TextEntry::make('applicable_to')->badge(),
                TextEntry::make('criticality')->badge(),
                TextEntry::make('response_time_minutes')->suffix(' minutes'),
                TextEntry::make('resolution_time_minutes')->suffix(' minutes'),
                TextEntry::make('uptime_percentage_target')->suffix('%')->placeholder('Not set'),
                IconEntry::make('is_active')->boolean(),
            ])->columns(3),
            Section::make('Rules')->schema([
                KeyValueEntry::make('escalation_rules'),
                KeyValueEntry::make('notification_rules'),
                KeyValueEntry::make('penalty_terms'),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('applicable_to')->badge(),
            TextColumn::make('criticality')->badge(),
            TextColumn::make('response_time_minutes')->label('Response')->suffix(' min')->sortable(),
            TextColumn::make('resolution_time_minutes')->label('Resolution')->suffix(' min')->sortable(),
            IconColumn::make('is_active')->boolean(),
        ])->filters([
            SelectFilter::make('applicable_to')->options(['asset' => 'Asset', 'work_order' => 'Work Order', 'service' => 'Service']),
            SelectFilter::make('criticality')->options(['critical' => 'Critical', 'high' => 'High', 'medium' => 'Medium', 'low' => 'Low']),
            TernaryFilter::make('is_active'),
        ])->recordActions([
            ViewAction::make(),
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSlaDefinitions::route('/'),
            'create' => CreateSlaDefinition::route('/create'),
            'view' => ViewSlaDefinition::route('/{record}'),
            'edit' => EditSlaDefinition::route('/{record}/edit'),
        ];
    }
}
