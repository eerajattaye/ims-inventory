<?php

namespace App\Filament\Resources\Core\DisposalRequests\Pages;

use App\Filament\Resources\Core\DisposalRequests\DisposalRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListDisposalRequests extends ListRecords
{
    protected static string $resource = DisposalRequestResource::class;
}
