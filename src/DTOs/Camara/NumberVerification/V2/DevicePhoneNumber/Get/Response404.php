<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\DevicePhoneNumber\Get;

use \InfobipSDK\Enums\Camara\KycMatch\V03\MatchModel\Post\Response404Status;
use \InfobipSDK\Enums\Camara\Location\V0\Verify\Post\{Response404Code, Response404Message};
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public Response404Code $code;

    public Response404Message $message;

    public Response404Status $status;
}
