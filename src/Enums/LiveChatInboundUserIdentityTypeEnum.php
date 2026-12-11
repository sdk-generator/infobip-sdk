<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Unique Person identifier type.
 *
 * Used by:
 * - 245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958.LiveChatInboundUserIdentityType
 */
enum LiveChatInboundUserIdentityTypeEnum: string
{
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNAL_ID';
    case PHONE = 'PHONE';
}
