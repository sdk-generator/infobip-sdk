<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Message type, describing type of message which is going to be sent over RCS
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.FreeFormRcsApiMtContentType
 */
enum FreeFormRcsApiMtContentTypeEnum: string
{
    case CARD = 'CARD';
    case CAROUSEL = 'CAROUSEL';
    case FILE = 'FILE';
    case TEXT = 'TEXT';
}
