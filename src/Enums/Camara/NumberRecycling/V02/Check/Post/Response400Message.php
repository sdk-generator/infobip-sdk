<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\NumberRecycling\V02\Check\Post;

enum Response400Message: string
{
    case ClientSpecifiedAnInvalidArgumentRequestBodyOrQueryParam = 'Client specified an invalid argument, request body or query param';
    case ClientSpecifiedAnInvalidRange = 'Client specified an invalid range.';
}
