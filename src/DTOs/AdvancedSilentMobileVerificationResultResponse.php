<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    AdvancedSilentMobileVerificationResultResponseResult, AdvancedSilentMobileVerificationResultResponseStatus
};
use \SDKRuntime\Models\DTO;

final class AdvancedSilentMobileVerificationResultResponse extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public AdvancedSilentMobileVerificationResultResponseResult $result;

    public AdvancedSilentMobileVerificationResultResponseStatus $status;

    public string $token;
}
