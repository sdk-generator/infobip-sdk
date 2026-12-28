<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DeliveryTimeZoneResponse: string
{
    case CUSTOMNOTEDITABLE = 'CUSTOM_NOT_EDITABLE';
    case DESTINATIONTIMEZONE = 'DESTINATION_TIME_ZONE';
    case USERTIMEZONE = 'USER_TIME_ZONE';
}
