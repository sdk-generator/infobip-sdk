<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventSourceType: string
{
    case CAMPAIGN = 'CAMPAIGN';
    case MO = 'MO';
    case URLOPTOUT = 'URL_OPT_OUT';
}
