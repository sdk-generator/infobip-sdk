<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Calls\Resource1\Calls\History\Get;

enum HangupSource: string
{
    case API = 'API';
    case ENDPOINT = 'ENDPOINT';
    case PLATFORM = 'PLATFORM';
}
