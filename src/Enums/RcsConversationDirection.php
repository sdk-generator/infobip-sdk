<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsConversationDirection: string
{
    case INBOUND = 'INBOUND';
    case OUTBOUND = 'OUTBOUND';
}
