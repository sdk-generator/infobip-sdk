<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.RcsInboundContentType
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.RcsInboundMessageContentType
 */
enum RcsInboundContentTypeEnum: string
{
    case FILE = 'FILE';
    case LOCATION = 'LOCATION';
    case SUGGESTION = 'SUGGESTION';
    case TEXT = 'TEXT';
}
