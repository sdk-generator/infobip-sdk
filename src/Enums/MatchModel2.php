<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MatchModel2: string
{
    case MATCHED = 'MATCHED';
    case NOTMATCHED = 'NOT_MATCHED';
    case NODATA = 'NO_DATA';
}
