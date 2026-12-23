<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Status21;
use \SDKRuntime\Models\DTO;

final class SilentMobileVerificationResponse200 extends DTO
{
    public string $deviceRedirectUrl;

    public Status21 $status;

    public string $token;
}
