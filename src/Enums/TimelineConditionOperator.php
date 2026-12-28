<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TimelineConditionOperator: string
{
    case AFTER = 'AFTER';
    case AFTERABS = 'AFTER_ABS';
    case BEFORE = 'BEFORE';
    case BEFOREABS = 'BEFORE_ABS';
    case BETWEEN = 'BETWEEN';
    case BETWEENABS = 'BETWEEN_ABS';
    case EMPTYModel = 'EMPTY';
}
