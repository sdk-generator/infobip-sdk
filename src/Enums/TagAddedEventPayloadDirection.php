<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TagAddedEventPayloadDirection: string
{
    case INBOUND = 'INBOUND';
    case OUTBOUND = 'OUTBOUND';
}
