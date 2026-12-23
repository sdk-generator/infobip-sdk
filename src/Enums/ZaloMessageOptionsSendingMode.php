<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ZaloMessageOptionsSendingMode: string
{
    case AUTO = 'AUTO';
    case OVERTHELIMIT = 'OVER_THE_LIMIT';
    case REGULAR = 'REGULAR';
}
