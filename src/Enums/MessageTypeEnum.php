<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The message type(s) this campaign will use to send messages.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.MessageType
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.NumberResourceCapabilityChannelDocs
 */
enum MessageTypeEnum: string
{
    case MMS = 'MMS';
    case SMS = 'SMS';
}
