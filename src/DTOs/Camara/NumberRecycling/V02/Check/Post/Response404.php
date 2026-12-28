<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberRecycling\V02\Check\Post;

use \InfobipSDK\Enums\Camara\KycMatch\V03\MatchModel\Post\{Response404Code, Response404Status};
use \InfobipSDK\Enums\Camara\NumberRecycling\V02\Check\Post\Response404Message;
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public Response404Code $code;

    public Response404Message $message;

    public Response404Status $status;
}
