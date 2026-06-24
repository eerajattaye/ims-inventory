<?php

namespace App\Filament\Resources\System\Users\Pages;

use App\Filament\Resources\System\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
