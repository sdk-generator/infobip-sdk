<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Call-to-action promotion method type
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.PromotionMethodType
 */
enum PromotionMethodTypeEnum: string
{
    case OUTDOOR = 'OUTDOOR';
    case POS = 'POS';
    case PRINT_ = 'PRINT';
    case RADIO = 'RADIO';
    case TV = 'TV';
    case WEB = 'WEB';
}
