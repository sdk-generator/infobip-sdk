<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OtpType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CopyCodeButtonApiData extends DTO
{
    #[Required]
    public OtpType $otpType;

    #[Length(min: 0, max: 25)]
    public string $text;
}
