<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2.LiveChatMessageContentType
 */
enum LiveChatMessageContentTypeEnum: string
{
    case AUDIO = 'AUDIO';
    case BUTTON = 'BUTTON';
    case CAROUSEL = 'CAROUSEL';
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
