<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InstagramDmInboundContentType: string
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
