<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233f.WorkingHoursStatus
 */
enum WorkingHoursStatusEnum: string
{
    case INSIDEOFWORKINGHOURS = 'INSIDE_OF_WORKING_HOURS';
    case OUTSIDEOFWORKINGHOURS = 'OUTSIDE_OF_WORKING_HOURS';
}
