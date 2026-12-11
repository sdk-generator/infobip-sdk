<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the indicator being sent
 *
 * Used by:
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.TypingIndicatorType
 */
enum TypingIndicatorTypeEnum: string
{
    case TYPINGEND = 'TYPING_END';
    case TYPINGSTART = 'TYPING_START';
}
