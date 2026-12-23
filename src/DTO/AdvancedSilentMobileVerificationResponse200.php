<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Status17;
use \SDKRuntime\Models\DTO;

final class AdvancedSilentMobileVerificationResponse200 extends DTO
{
    public Status17 $status;

    public string $token;
}
