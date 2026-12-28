<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LiveChatMessageContentType: string
{
    case AUDIO = 'AUDIO';
    case BUTTON = 'BUTTON';
    case CAROUSEL = 'CAROUSEL';
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
