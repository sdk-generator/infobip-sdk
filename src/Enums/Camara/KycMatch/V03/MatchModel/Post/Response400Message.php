<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Camara\KycMatch\V03\MatchModel\Post;

enum Response400Message: string
{
    case ClientSpecifiedAnInvalidArgumentRequestBodyOrQueryParam = 'Client specified an invalid argument, request body or query param';
}
