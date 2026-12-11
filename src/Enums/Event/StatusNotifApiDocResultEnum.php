<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Event;

/**
 * Name of event that is received.
 *
 * Used by:
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.WebhookStatusNotifApiDocResult.Event
 */
enum StatusNotifApiDocResultEnum: string
{
    case RESOURCEREQUESTSTATUSUPDATE = 'RESOURCE_REQUEST_STATUS_UPDATE';
}
