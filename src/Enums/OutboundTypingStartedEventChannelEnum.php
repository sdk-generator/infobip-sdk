<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Messaging channel used for sending an event.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.OutboundTypingStartedEventChannel
 */
enum OutboundTypingStartedEventChannelEnum: string
{
    case APPLEMB = 'APPLE_MB';
    case RCS = 'RCS';
    case WHATSAPP = 'WHATSAPP';
}
