<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AllowedDay: string
{
    case FRIDAY = 'FRIDAY';
    case MONDAY = 'MONDAY';
    case SATURDAY = 'SATURDAY';
    case SUNDAY = 'SUNDAY';
    case THURSDAY = 'THURSDAY';
    case TUESDAY = 'TUESDAY';
    case WEDNESDAY = 'WEDNESDAY';
}
