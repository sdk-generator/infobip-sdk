<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventPayloadSessionEndedRawPayloadEndedByType: string
{
    case SYSTEM = 'SYSTEM';
    case USER = 'USER';
}
