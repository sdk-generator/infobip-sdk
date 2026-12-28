<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SourceType: string
{
    case CAMPAIGN = 'CAMPAIGN';
    case CUSTOM = 'CUSTOM';
    case MO = 'MO';
    case URLOPTOUT = 'URL_OPT_OUT';
}
