<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberVerification\V2\Dcql\DevicePhoneNumber\Post;

use \InfobipSDK\Enums\{Code, Message, Status15};
use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public Code $code;

    public Message $message;

    public Status15 $status;
}
