<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TikTokReferralSourceStatus: string
{
    case PASS = 'PASS';
    case REJECT = 'REJECT';
    case UNKNOWN = 'UNKNOWN';
}
