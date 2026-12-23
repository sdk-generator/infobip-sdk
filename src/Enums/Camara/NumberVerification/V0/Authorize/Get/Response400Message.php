<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\NumberVerification\V0\Authorize\Get;

enum Response400Message: string
{
    case ClientSpecifiedAnInvalidArgumentRequestBodyOrQueryParam = 'Client specified an invalid argument, request body or query param';
}
