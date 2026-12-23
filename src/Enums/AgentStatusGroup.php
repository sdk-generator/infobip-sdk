<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AgentStatusGroup: string
{
    case ACTIVE = 'ACTIVE';
    case AWAY = 'AWAY';
    case BUSY = 'BUSY';
    case INVISIBLE = 'INVISIBLE';
}
