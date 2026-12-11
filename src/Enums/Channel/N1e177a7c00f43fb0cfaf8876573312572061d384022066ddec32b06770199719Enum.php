<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Channel;

/**
 * Channel through which the score is submitted, e.g., 'WHATSAPP', 'WEB', etc.
 *
 * Used by:
 * - 1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719.Channel
 */
enum N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719Enum: string
{
    case RCS = 'RCS';
    case UNKNOWN = 'UNKNOWN';
    case WEB = 'WEB';
    case WHATSAPP = 'WHATSAPP';
}
