<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotOutboundContentType: string
{
    case CAROUSEL = 'CAROUSEL';
    case CONTACT = 'CONTACT';
    case FILE = 'FILE';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case STICKER = 'STICKER';
    case TEXT = 'TEXT';
    case URL = 'URL';
    case VIDEO = 'VIDEO';
}
