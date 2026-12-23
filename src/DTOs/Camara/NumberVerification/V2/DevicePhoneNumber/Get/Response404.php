<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\DevicePhoneNumber\Get;

use \InfobipSDK\Enums\{Code5, Message5, Status16};
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public Code5 $code;

    public Message5 $message;

    public Status16 $status;
}
