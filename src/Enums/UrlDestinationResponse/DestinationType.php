<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\UrlDestinationResponse;

enum DestinationType: string
{
    case APPLICATION = 'APPLICATION';
    case ENDPOINT = 'ENDPOINT';
    case URL = 'URL';
}
