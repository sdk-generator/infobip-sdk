<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ApiRelativeTimeRange: string
{
    case LASTMONTH = 'LAST_MONTH';
    case LASTWEEK = 'LAST_WEEK';
    case LASTYEAR = 'LAST_YEAR';
    case TODAY = 'TODAY';
    case YESTERDAY = 'YESTERDAY';
}
