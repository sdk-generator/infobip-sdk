<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotInboundMessageType: string
{
    case CONTACT = 'CONTACT';
    case FILE = 'FILE';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case STICKER = 'STICKER';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
