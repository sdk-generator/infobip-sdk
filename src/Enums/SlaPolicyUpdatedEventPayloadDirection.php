<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SlaPolicyUpdatedEventPayloadDirection: string
{
    case INBOUND = 'INBOUND';
    case OUTBOUND = 'OUTBOUND';
}
