<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Messenger\Button;

enum ButtonType: string
{
    case CALL = 'CALL';
    case POSTBACK = 'POSTBACK';
    case URL = 'URL';
}
