<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Status16;
use \SDKRuntime\Models\DTO;

final class SynchronousSilentMobileVerificationResponse422 extends DTO
{
    public ?ErrorDto $error;

    public Status16 $result;

    public string $token;
}
