<?php

namespace App\Filament\Resources\Inventory\StockTakes\Pages;

use App\Filament\Resources\Inventory\StockTakes\StockTakeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStockTakes extends ListRecords
{
    protected static string $resource = StockTakeResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
