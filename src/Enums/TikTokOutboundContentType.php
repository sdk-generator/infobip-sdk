<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TikTokOutboundContentType: string
{
    case IMAGE = 'IMAGE';
    case SHAREPOST = 'SHARE_POST';
    case TEXT = 'TEXT';
}
