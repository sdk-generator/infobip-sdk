<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TikTokInboundContentType: string
{
    case IMAGE = 'IMAGE';
    case REACTION = 'REACTION';
    case REFERRALAD = 'REFERRAL_AD';
    case REFERRALSHORTLINK = 'REFERRAL_SHORT_LINK';
    case SHAREPOST = 'SHARE_POST';
    case TEXT = 'TEXT';
}
