<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code8, Message10, Status11};
use \SDKRuntime\Models\DTO;

final class SimSwapCheckResponse404 extends DTO
{
    public Code8 $code;

    public Message10 $message;

    public Status11 $status;
}
