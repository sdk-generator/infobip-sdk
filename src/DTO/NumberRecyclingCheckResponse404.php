<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code2, Message7, Status16};
use \SDKRuntime\Models\DTO;

final class NumberRecyclingCheckResponse404 extends DTO
{
    public Code2 $code;

    public Message7 $message;

    public Status16 $status;
}
