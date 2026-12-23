<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CardActionType: string
{
    case POSTBACKDATA = 'POSTBACK_DATA';
    case URL = 'URL';
}
