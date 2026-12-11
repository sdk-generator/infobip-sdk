<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Time window over which the bounce rate was calculated.
 *
 * Used by:
 * - ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0.WebhookScope
 */
enum WebhookScopeEnum: string
{
    case DAILY = 'DAILY';
    case HOURLY = 'HOURLY';
}
