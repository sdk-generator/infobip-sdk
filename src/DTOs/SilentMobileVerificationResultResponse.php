<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Result2;
use \SDKRuntime\Models\DTO;

final class SilentMobileVerificationResultResponse extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public Result2 $result;

    public string $token;
}
