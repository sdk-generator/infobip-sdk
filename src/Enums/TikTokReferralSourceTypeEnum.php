<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Referral source type.
 *
 * Used by:
 * - e2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7c.TikTokReferralSourceType
 */
enum TikTokReferralSourceTypeEnum: string
{
    case AD = 'AD';
    case SHORTLINK = 'SHORT_LINK';
}
