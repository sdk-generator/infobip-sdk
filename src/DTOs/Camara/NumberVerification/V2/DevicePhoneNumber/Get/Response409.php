<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\DevicePhoneNumber\Get;

use \InfobipSDK\Enums\{Code7, Message9, Status19};
use \SDKRuntime\Models\DTO;

final class Response409 extends DTO
{
    public Code7 $code;

    public Message9 $message;

    public Status19 $status;
}
