<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\KycMatch\V03\MatchModel\Post;

use \InfobipSDK\Enums\{Code3, Message3, Status17};
use \SDKRuntime\Models\DTO;

final class Response422 extends DTO
{
    public Code3 $code;

    public Message3 $message;

    public Status17 $status;
}
