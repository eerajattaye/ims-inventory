<?php

namespace App\Filament\Resources\System\Tags;

use App\Filament\Resources\System\Tags\Pages\CreateTag;
use App\Filament\Resources\System\Tags\Pages\EditTag;
use App\Filament\Resources\System\Tags\Pages\ListTags;
use App\Filament\Resources\System\Tags\Pages\ViewTag;
use App\Filament\Resources\System\Tags\Schemas\TagForm;
use App\Filament\Resources\System\Tags\Schemas\TagInfolist;
use App\Filament\Resources\System\Tags\Tables\TagsTable;
use App\Models\Tag;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TagResource extends Resource
{
    protected static ?string $model = Tag::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;
    protected static string|UnitEnum|null $navigationGroup = 'System';
    protected static ?int $navigationSort = 8;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return TagForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TagInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TagsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTags::route('/'),
            'create' => CreateTag::route('/create'),
            'view' => ViewTag::route('/{record}'),
            'edit' => EditTag::route('/{record}/edit'),
        ];
    }
}
