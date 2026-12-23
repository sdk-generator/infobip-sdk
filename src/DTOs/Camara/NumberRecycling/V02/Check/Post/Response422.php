<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\NumberRecycling\V02\Check\Post;

use \InfobipSDK\Enums\{Code3, Message8, Status17};
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    public Code3 $code;

    public Message8 $message;

    public Status17 $status;
}
