<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The interaction type of the message that was sent. Note: this describes the message structure, not the billing category, which may differ.
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.RcsMessageInteractionType
 */
enum RcsMessageInteractionTypeEnum: string
{
    case BASICMESSAGE = 'BASIC_MESSAGE';
    case RICHMEDIAMESSAGE = 'RICH_MEDIA_MESSAGE';
    case RICHMESSAGE = 'RICH_MESSAGE';
    case SINGLEMESSAGE = 'SINGLE_MESSAGE';
}
