<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WorkingHoursStatus: string
{
    case INSIDEOFWORKINGHOURS = 'INSIDE_OF_WORKING_HOURS';
    case OUTSIDEOFWORKINGHOURS = 'OUTSIDE_OF_WORKING_HOURS';
}
