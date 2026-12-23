<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum HangupSource2: string
{
    case API = 'API';
    case ENDPOINT = 'ENDPOINT';
    case PLATFORM = 'PLATFORM';
}
