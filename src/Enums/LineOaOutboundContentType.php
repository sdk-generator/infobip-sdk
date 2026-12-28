<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LineOaOutboundContentType: string
{
    case AUDIO = 'AUDIO';
    case FLEX = 'FLEX';
    case IMAGE = 'IMAGE';
    case IMAGEMAP = 'IMAGEMAP';
    case LOCATION = 'LOCATION';
    case MULTIPART = 'MULTIPART';
    case STICKER = 'STICKER';
    case TEMPLATE = 'TEMPLATE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
