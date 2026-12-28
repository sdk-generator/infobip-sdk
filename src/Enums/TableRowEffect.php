<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TableRowEffect: string
{
    case BASICS = 'BASICS';
    case ERROR = 'ERROR';
    case NOTE = 'NOTE';
    case NOEFFECT = 'NO_EFFECT';
    case SUCCESS = 'SUCCESS';
    case UPDATE = 'UPDATE';
}
