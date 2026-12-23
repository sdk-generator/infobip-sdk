<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ActionType: string
{
    case MESSAGE = 'MESSAGE';
    case POSTBACK = 'POSTBACK';
    case URI = 'URI';
}
