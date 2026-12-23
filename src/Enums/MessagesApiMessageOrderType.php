<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageOrderType: string
{
    case DIGITALGOODS = 'DIGITAL_GOODS';
    case PHYSICALGOODS = 'PHYSICAL_GOODS';
}
