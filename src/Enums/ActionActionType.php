<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ActionActionType: string
{
    case MESSAGE = 'MESSAGE';
    case POSTBACK = 'POSTBACK';
    case URI = 'URI';
}
