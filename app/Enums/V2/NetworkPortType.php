<?php

namespace App\Enums\V2;

enum NetworkPortType: string
{
    case ETHERNET = 'ethernet';
    case FIBER = 'fiber';
    case SERIAL = 'serial';
    case CONSOLE = 'console';
    case MANAGEMENT = 'management';
    case SFP = 'sfp';
    case SFP_PLUS = 'sfp_plus';
    case QSFP = 'qsfp';
    case QSFP28 = 'qsfp28';
    case QSFP_DD = 'qsfp_dd';
    case USB = 'usb';
    case POWER = 'power';
    case PDU = 'pdu';
    case PATCH_PANEL = 'patch_panel';
    public function label(): string
    {
        return strtoupper(str_replace('_', ' ', $this->value));
    }
}
