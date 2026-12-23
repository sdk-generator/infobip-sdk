<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code7, Message9, Status13};
use \SDKRuntime\Models\DTO;

final class VerifyNumberV2Response409 extends DTO
{
    public Code7 $code;

    public Message9 $message;

    public Status13 $status;
}
