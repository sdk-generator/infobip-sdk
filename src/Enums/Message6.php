<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Message6: string
{
    case ClientSpecifiedAnInvalidArgumentRequestBodyOrQueryParam = 'Client specified an invalid argument, request body or query param';
    case ClientSpecifiedAnInvalidRange = 'Client specified an invalid range.';
}
