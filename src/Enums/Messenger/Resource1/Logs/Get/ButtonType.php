<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Messenger\Resource1\Logs\Get;

enum ButtonType: string
{
    case CALL = 'CALL';
    case POSTBACK = 'POSTBACK';
    case URL = 'URL';
}
