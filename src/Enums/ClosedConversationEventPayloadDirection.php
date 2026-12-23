<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ClosedConversationEventPayloadDirection: string
{
    case INBOUND = 'INBOUND';
    case OUTBOUND = 'OUTBOUND';
}
