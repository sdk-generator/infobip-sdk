<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Event;

/**
 * The name of the event.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BrandAuthUpdateWebhookMessage.Event
 */
enum UpdateWebhookMessageEnum: string
{
    case BRANDAUTHUPDATE = 'BRAND_AUTH_UPDATE';
}
