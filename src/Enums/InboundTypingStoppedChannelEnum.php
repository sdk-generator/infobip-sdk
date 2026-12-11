<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Messaging channel used for sending a message.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.InboundTypingStoppedChannel
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.OutboundTypingStoppedEventChannel
 */
enum InboundTypingStoppedChannelEnum: string
{
    case APPLEMB = 'APPLE_MB';
}
