<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code3, Message8, Status17};
use \SDKRuntime\Models\DTO;

final class NumberRecyclingCheckResponse422 extends DTO
{
    public Code3 $code;

    public Message8 $message;

    public Status17 $status;
}
