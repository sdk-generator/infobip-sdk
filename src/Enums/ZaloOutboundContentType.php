<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ZaloOutboundContentType: string
{
    case FILE = 'FILE';
    case GIF = 'GIF';
    case IMAGE = 'IMAGE';
    case QUOTECONSULTATION = 'QUOTE_CONSULTATION';
    case REACTION = 'REACTION';
    case STICKER = 'STICKER';
    case TEMPLATE = 'TEMPLATE';
    case TEXT = 'TEXT';
    case USERINFORMATIONREQUESTFORM = 'USER_INFORMATION_REQUEST_FORM';
}
