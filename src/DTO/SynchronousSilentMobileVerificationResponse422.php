<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Result4;
use \SDKRuntime\Models\DTO;

final class SynchronousSilentMobileVerificationResponse422 extends DTO
{
    public ?ErrorDto $error;

    public Result4 $result;

    public string $token;
}
