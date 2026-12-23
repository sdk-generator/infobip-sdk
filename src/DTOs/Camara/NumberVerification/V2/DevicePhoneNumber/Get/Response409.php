<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\DevicePhoneNumber\Get;

use \InfobipSDK\Enums\Camara\NumberVerification\V2\DevicePhoneNumber\Get\{
    Response409Code, Response409Message, Response409Status
};
use \SDKRuntime\Models\DTO;

final class Response409 extends DTO
{
    public Response409Code $code;

    public Response409Message $message;

    public Response409Status $status;
}
