<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum QueryAggregateDataStatus: string
{
    case FAILED = 'FAILED';
    case SUCCESS = 'SUCCESS';
}
