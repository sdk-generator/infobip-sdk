<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberRecycling\V02\Check\Post;

use \InfobipSDK\Enums\Camara\KycMatch\V03\MatchModel\Post\Response400Status;
use \InfobipSDK\Enums\Camara\NumberRecycling\V02\Check\Post\{Response400Code, Response400Message};
use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public Response400Code $code;

    public Response400Message $message;

    public Response400Status $status;
}
