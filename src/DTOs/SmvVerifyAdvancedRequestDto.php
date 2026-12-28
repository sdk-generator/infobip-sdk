<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmvVerifyAdvancedRequestDto extends DTO
{
    #[Required]
    public string $callbackUrl;

    #[Required]
    public bool $consentGranted;

    public string $deviceIp;

    #[Format('int32')]
    public int $devicePort;

    #[Required]
    public string $phoneNumber;

    public string $returnUrl;

    public SimSwapCheckDto $simSwapCheck;

    public SmsFailoverDto $smsFailover;
}
