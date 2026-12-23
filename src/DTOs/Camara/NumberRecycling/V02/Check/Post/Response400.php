<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberRecycling\V02\Check\Post;

use \InfobipSDK\Enums\{Code6, Message6, Status15};
use \SDKRuntime\Models\DTO;

final class Response400 extends DTO
{
    public Code6 $code;

    public Message6 $message;

    public Status15 $status;
}
