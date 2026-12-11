<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181.InstagramDmInboundContentType
 */
enum InstagramDmInboundContentTypeEnum: string
{
    case AUDIO = 'AUDIO';
    case FILE = 'FILE';
    case IGPOST = 'IG_POST';
    case IGREEL = 'IG_REEL';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case LOCATIONURL = 'LOCATION_URL';
    case POSTBACK = 'POSTBACK';
    case PRODUCT = 'PRODUCT';
    case SHARE = 'SHARE';
    case STORYMENTION = 'STORY_MENTION';
    case TEXT = 'TEXT';
    case UNKNOWN = 'UNKNOWN';
    case URL = 'URL';
    case VIDEO = 'VIDEO';
}
