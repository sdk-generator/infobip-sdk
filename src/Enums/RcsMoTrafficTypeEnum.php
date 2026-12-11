<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Traffic type applied to the MO message. Null for not chargeable messages.
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.RcsMoTrafficType
 */
enum RcsMoTrafficTypeEnum: string
{
    case BASIC = 'BASIC';
    case RICH = 'RICH';
    case RICHMEDIA = 'RICH_MEDIA';
    case SINGLE = 'SINGLE';
}
