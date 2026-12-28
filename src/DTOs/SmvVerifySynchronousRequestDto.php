<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SmvVerifySynchronousRequestDto extends DTO
{
    #[Required]
    public bool $consentGranted;

    #[Required]
    public string $deviceIp;

    #[Required, Format('int32')]
    public int $devicePort;

    #[Required]
    public string $phoneNumber;
}
