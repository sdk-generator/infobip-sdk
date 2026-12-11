<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Message processing status.
 *
 * Used by:
 * - 0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8.OpenChannelMessageResponseStatus
 */
enum OpenChannelMessageResponseStatusEnum: string
{
    case MESSAGEACCEPTED = 'MESSAGE_ACCEPTED';
}
