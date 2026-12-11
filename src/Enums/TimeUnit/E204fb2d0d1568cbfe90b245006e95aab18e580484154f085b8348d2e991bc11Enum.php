<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\TimeUnit;

/**
 * The message validity period time unit, allowing finer time granulation.
 *
 * Used by:
 * - e204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11.TimeUnit
 */
enum E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Enum: string
{
    case DAYS = 'DAYS';
    case HOURS = 'HOURS';
    case MICROSECONDS = 'MICROSECONDS';
    case MILLISECONDS = 'MILLISECONDS';
    case MINUTES = 'MINUTES';
    case NANOSECONDS = 'NANOSECONDS';
    case SECONDS = 'SECONDS';
}
