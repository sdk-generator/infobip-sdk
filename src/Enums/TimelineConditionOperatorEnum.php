<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The operators AFTER, BEFORE, and BETWEEN can be used to specify relative time periods, while their counterparts with the suffix _ABS (e.g., AFTER_ABS, BEFORE_ABS, BETWEEN_ABS) are used for absolute time values. These operators can be applied with start and end attributes to define the beginning and ending points of the time. Units need to be used with relative operators to specify the duration of the time periods.
 *
 * Used by:
 * - d76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91c.TimelineConditionOperator
 */
enum TimelineConditionOperatorEnum: string
{
    case AFTER = 'AFTER';
    case AFTERABS = 'AFTER_ABS';
    case BEFORE = 'BEFORE';
    case BEFOREABS = 'BEFORE_ABS';
    case BETWEEN = 'BETWEEN';
    case BETWEENABS = 'BETWEEN_ABS';
    case EMPTY_ = 'EMPTY';
}
