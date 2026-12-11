<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The new brand vet status.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.WebhookBrandVetStatus
 */
enum WebhookBrandVetStatusEnum: string
{
    case FAILURE = 'FAILURE';
    case SUCCESS = 'SUCCESS';
}
