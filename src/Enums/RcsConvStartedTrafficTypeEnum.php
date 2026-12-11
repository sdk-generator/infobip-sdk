<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Traffic type applied to the inbound or outbound RCS message. Null for non chargeable RCS messages.
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.RcsConvStartedTrafficType
 */
enum RcsConvStartedTrafficTypeEnum: string
{
    case A2PCONVERSATION = 'A2P_CONVERSATION';
    case A2PINTERACTIVESESSION = 'A2P_INTERACTIVE_SESSION';
    case P2AINTERACTIVESESSION = 'P2A_INTERACTIVE_SESSION';
}
