<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OrderType: string
{
    case DIGITALGOODS = 'DIGITAL_GOODS';
    case PHYSICALGOODS = 'PHYSICAL_GOODS';
}
