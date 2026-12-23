<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\SimSwap\V0\Check\Post;

use \InfobipSDK\Enums\{Code8, Message10, Status16};
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public Code8 $code;

    public Message10 $message;

    public Status16 $status;
}
