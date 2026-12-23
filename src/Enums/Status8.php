<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Status8: string
{
    case CLOSED = 'CLOSED';
    case OPEN = 'OPEN';
    case SOLVED = 'SOLVED';
    case WAITING = 'WAITING';
}
