<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Time units for relative operators.
 *
 * Used by:
 * - d76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91c.TimelineConditionUnits
 */
enum TimelineConditionUnitsEnum: string
{
    case DAYS = 'DAYS';
    case HOURS = 'HOURS';
    case MINUTES = 'MINUTES';
}
