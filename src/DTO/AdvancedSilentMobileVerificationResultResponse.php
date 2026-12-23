<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Result, Status4};
use \SDKRuntime\Models\DTO;

final class AdvancedSilentMobileVerificationResultResponse extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public Result $result;

    public Status4 $status;

    public string $token;
}
