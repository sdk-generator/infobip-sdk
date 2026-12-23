<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code5, Message5, Status16};
use \SDKRuntime\Models\DTO;

final class VerifyDeviceLocationResponse404 extends DTO
{
    public Code5 $code;

    public Message5 $message;

    public Status16 $status;
}
