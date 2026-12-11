<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Event type.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiOutboundEventType
 */
enum MessagesApiOutboundEventTypeEnum: string
{
    case SEEN = 'SEEN';
    case TYPINGSTARTED = 'TYPING_STARTED';
    case TYPINGSTOPPED = 'TYPING_STOPPED';
}
