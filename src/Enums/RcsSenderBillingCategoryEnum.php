<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Billing category for the sender. Following billing categories are available:
 * * `NON_CONVERSATIONAL`: Messages billed as standard RCS message that allows richer messaging experience. Never billed as `CONVERSATIONAL`.
 * * `CONVERSATIONAL`: Billed as session in which user and agent can exchange a series of messages.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsSenderBillingCategory
 */
enum RcsSenderBillingCategoryEnum: string
{
    case CONVERSATIONAL = 'CONVERSATIONAL';
    case NONCONVERSATIONAL = 'NON_CONVERSATIONAL';
}
