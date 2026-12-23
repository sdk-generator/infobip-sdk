<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Result3;
use \SDKRuntime\Models\DTO;

final class SynchronousSilentMobileVerificationResponse200 extends DTO
{
    public Result3 $result;

    public string $token;
}
