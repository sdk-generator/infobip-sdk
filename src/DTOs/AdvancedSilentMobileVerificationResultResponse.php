<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Result, Status9};
use \SDKRuntime\Models\DTO;

final class AdvancedSilentMobileVerificationResultResponse extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public Result $result;

    public Status9 $status;

    public string $token;
}
