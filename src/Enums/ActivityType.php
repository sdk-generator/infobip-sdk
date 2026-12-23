<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ActivityType: string
{
    case CONNECTED = 'CONNECTED';
    case DISCONNECTED = 'DISCONNECTED';
}
