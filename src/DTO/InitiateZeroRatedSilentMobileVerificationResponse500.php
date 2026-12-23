<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class InitiateZeroRatedSilentMobileVerificationResponse500 extends DTO
{
    public ?ErrorDto $error;

    public string $token;
}
