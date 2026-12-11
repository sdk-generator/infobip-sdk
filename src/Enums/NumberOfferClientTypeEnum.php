<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of client. LOCAL resolves numbers preferring local options, falling back to international if none are available. INTERNATIONAL and null resolve international numbers only.
 *
 * Used by:
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.NumberOfferClientType
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.TrafficOrigin
 */
enum NumberOfferClientTypeEnum: string
{
    case INTERNATIONAL = 'INTERNATIONAL';
    case LOCAL = 'LOCAL';
}
