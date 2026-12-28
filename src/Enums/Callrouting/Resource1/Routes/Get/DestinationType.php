<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Callrouting\Resource1\Routes\Get;

enum DestinationType: string
{
    case APPLICATION = 'APPLICATION';
    case ENDPOINT = 'ENDPOINT';
    case URL = 'URL';
}
