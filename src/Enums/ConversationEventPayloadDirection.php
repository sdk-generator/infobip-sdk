<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConversationEventPayloadDirection: string
{
    case INBOUND = 'INBOUND';
    case OUTBOUND = 'OUTBOUND';
}
