<?php

namespace App\Filament\Resources\Inventory\StockTakes\Pages;

use App\Filament\Resources\Inventory\StockTakes\StockTakeResource;
use App\Models\V2\StockTake;
use App\Services\V2\StockTakeService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateStockTake extends CreateRecord
{
    protected static string $resource = StockTakeResource::class;
    protected function handleRecordCreation(array $data): Model { return StockTakeService::createStockTake($data); }
}
