<?php

namespace App\Enums\V1;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum TransferStatus: string implements HasLabel, HasColor
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case IN_TRANSIT = 'in_transit';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

   public function getLabel(): string|Htmlable|null
   {
       return match ($this) {
           self::PENDING => 'Pending',
           self::APPROVED => 'Approved',
           self::IN_TRANSIT => 'In Transit',
           self::COMPLETED => 'Completed',
           self::CANCELLED => 'Cancelled',
       };
   }

   public function getColor(): string|array|null
   {
       return match ($this) {
           self::PENDING => 'warning',
           self::APPROVED => 'info',
           self::IN_TRANSIT => 'primary',
           self::COMPLETED => 'success',
           self::CANCELLED => 'danger',
       };
   }

}
