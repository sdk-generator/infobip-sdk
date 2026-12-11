<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Style of the message.
 *
 * Used by:
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.InteractiveDataMessageStyle
 */
enum InteractiveDataMessageStyleEnum: string
{
    case ICON = 'ICON';
    case LARGE = 'LARGE';
    case SMALL = 'SMALL';
}
