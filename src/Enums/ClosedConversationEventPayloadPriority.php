<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ClosedConversationEventPayloadPriority: string
{
    case HIGH = 'HIGH';
    case LOW = 'LOW';
    case NORMAL = 'NORMAL';
    case URGENT = 'URGENT';
}
