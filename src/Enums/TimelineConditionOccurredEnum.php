<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Specifies whether an event is occurring for the first or last time within a given period. Additionally, we can use an operator to specify if any event has occurred or never occurred within the specified timeframe.
 *
 * Used by:
 * - d76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91c.TimelineConditionOccurred
 */
enum TimelineConditionOccurredEnum: string
{
    case ALL = 'ALL';
    case FIRST = 'FIRST';
    case LAST = 'LAST';
    case NOT = 'NOT';
}
