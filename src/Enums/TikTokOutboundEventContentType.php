<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TikTokOutboundEventContentType: string
{
    case MARKASREAD = 'MARK_AS_READ';
    case TYPINGINDICATOR = 'TYPING_INDICATOR';
}
