<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\KycMatch\V03\MatchModel\Post;

use \InfobipSDK\Enums\{Code2, Message2, Status16};
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public Code2 $code;

    public Message2 $message;

    public Status16 $status;
}
