<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FacebookInboundContentType: string
{
    case AUDIO = 'AUDIO';
    case FALLBACK = 'FALLBACK';
    case FILE = 'FILE';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case LOCATIONURL = 'LOCATION_URL';
    case POSTBACK = 'POSTBACK';
    case TEXT = 'TEXT';
    case UNKNOWN = 'UNKNOWN';
    case URL = 'URL';
    case VIDEO = 'VIDEO';
}
