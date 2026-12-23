<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code4, Message4, Status13};
use \SDKRuntime\Models\DTO;

final class CreateVerifyDcqlRequestResponse500 extends DTO
{
    public Code4 $code;

    public Message4 $message;

    public Status13 $status;
}
