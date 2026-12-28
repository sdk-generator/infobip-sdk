<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\SimSwap\V0\RetrieveDate\Post;

enum Response400Message: string
{
    case ClientSpecifiedAnInvalidArgumentRequestBodyOrQueryParam = 'Client specified an invalid argument, request body or query param';
}
