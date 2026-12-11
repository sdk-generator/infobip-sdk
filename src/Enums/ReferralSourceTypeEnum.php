<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates the source of the referral. Takes the value of `UNKNOWN` if there's no value or the value is different from `AD` or `POST`.
 *
 * Used by:
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.Referral.SourceType
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.ReferralSourceType
 */
enum ReferralSourceTypeEnum: string
{
    case AD = 'AD';
    case POST = 'POST';
    case UNKNOWN = 'UNKNOWN';
}
