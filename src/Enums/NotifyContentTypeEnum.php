<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The preferred content type for the RCS capability check report.
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.CapabilityCheckAsyncRequest.NotifyContentType
 */
enum NotifyContentTypeEnum: string
{
    case Applicationjson = 'application/json';
    case Applicationxml = 'application/xml';
}
