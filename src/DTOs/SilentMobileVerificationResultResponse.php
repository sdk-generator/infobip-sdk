<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SilentMobileVerificationResultResponseResult;
use \SDKRuntime\Models\DTO;

final class SilentMobileVerificationResultResponse extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public SilentMobileVerificationResultResponseResult $result;

    public string $token;
}
