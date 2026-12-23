<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ButtonPayloadType: string
{
    case POSTBACK = 'POSTBACK';
    case URL = 'URL';
}
