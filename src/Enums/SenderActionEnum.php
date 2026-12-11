<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0.SenderAction
 */
enum SenderActionEnum: string
{
    case MARKSEEN = 'MARK_SEEN';
    case TYPINGOFF = 'TYPING_OFF';
    case TYPINGON = 'TYPING_ON';
}
