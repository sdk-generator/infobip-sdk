<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Status20: string
{
    case ACTIVE = 'ACTIVE';
    case AWAY = 'AWAY';
    case BUSY = 'BUSY';
    case INVISIBLE = 'INVISIBLE';
}
