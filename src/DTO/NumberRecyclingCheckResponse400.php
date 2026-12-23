<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code6, Message6, Status10};
use \SDKRuntime\Models\DTO;

final class NumberRecyclingCheckResponse400 extends DTO
{
    public Code6 $code;

    public Message6 $message;

    public Status10 $status;
}
