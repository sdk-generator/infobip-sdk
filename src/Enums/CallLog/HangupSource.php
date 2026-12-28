<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\CallLog;

enum HangupSource: string
{
    case API = 'API';
    case ENDPOINT = 'ENDPOINT';
    case PLATFORM = 'PLATFORM';
}
