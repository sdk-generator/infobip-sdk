<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ButtonType3: string
{
    case CALL = 'CALL';
    case POSTBACK = 'POSTBACK';
    case URL = 'URL';
}
