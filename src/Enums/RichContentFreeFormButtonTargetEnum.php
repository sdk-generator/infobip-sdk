<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Button target. Opens the URL in an external browser if set to 'OUT'.
 *
 * Used by:
 * - 3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c.RichContentFreeFormButtonTarget
 * - 3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c.TextAndImageFreeFormButtonTarget
 */
enum RichContentFreeFormButtonTargetEnum: string
{
    case OUT = 'OUT';
}
