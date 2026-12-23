<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\Dcql\DevicePhoneNumber\Post;

use \InfobipSDK\Enums\{Code4, Message4, Status18};
use \SDKRuntime\Models\DTO;

final class Response500 extends DTO
{
    public Code4 $code;

    public Message4 $message;

    public Status18 $status;
}
