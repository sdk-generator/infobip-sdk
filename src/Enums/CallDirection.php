<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallDirection: string
{
    case INBOUND = 'INBOUND';
    case OUTBOUND = 'OUTBOUND';
}
