<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Type;

/**
 * Defines what kind of requests you want to receive on a webhook. `ON_END` - only final status at the end, `ON_STATUS_CHANGE` - any change in the scenario.
 *
 * Used by:
 * - 8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9.WebhookInfo.Type
 */
enum WebhookInfoEnum: string
{
    case ONEND = 'ON_END';
    case ONSTATUSCHANGE = 'ON_STATUS_CHANGE';
}
