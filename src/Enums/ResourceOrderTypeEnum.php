<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Resource request type the error applies to, or null if it applies to all types.
 *
 * Used by:
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.ResourceOrderType
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.WebhookReminderNotifApiDoc.Type
 */
enum ResourceOrderTypeEnum: string
{
    case ALPHANUMERICREGISTRATION = 'ALPHANUMERIC_REGISTRATION';
    case NUMBERPURCHASE = 'NUMBER_PURCHASE';
    case RCSSENDERLAUNCH = 'RCS_SENDER_LAUNCH';
}
