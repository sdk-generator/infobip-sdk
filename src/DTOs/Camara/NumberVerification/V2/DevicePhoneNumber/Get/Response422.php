<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\DevicePhoneNumber\Get;

use \InfobipSDK\Enums\Camara\NumberVerification\V2\DevicePhoneNumber\Get\{
    Response422Code, Response422Message, Response422Status
};
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    public Response422Code $code;

    public Response422Message $message;

    public Response422Status $status;
}
