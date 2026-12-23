<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Status22;
use \SDKRuntime\Models\DTO;

final class AdvancedSilentMobileVerificationResponse500 extends DTO
{
    public ?ErrorDto $error;

    public Status22 $status;

    public string $token;
}
