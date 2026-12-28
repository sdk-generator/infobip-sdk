<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LiveChatInboundMessageContentType: string
{
    case AUDIO = 'AUDIO';
    case BUNDLE = 'BUNDLE';
    case BUTTONREPLY = 'BUTTON_REPLY';
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
