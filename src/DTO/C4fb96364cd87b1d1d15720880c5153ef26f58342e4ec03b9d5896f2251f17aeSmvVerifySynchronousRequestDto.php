<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSmvVerifySynchronousRequestDto extends DTO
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
