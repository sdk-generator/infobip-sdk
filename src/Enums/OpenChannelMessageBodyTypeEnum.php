<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8.OpenChannelMessageBodyType
 */
enum OpenChannelMessageBodyTypeEnum: string
{
    case AUDIO = 'AUDIO';
    case FILE = 'FILE';
    case IMAGE = 'IMAGE';
    case JSON = 'JSON';
    case TEXT = 'TEXT';
}
