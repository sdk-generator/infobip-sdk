<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CopyCodeButtonApiDataOtpType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CopyCodeButtonApiData extends DTO
{
    #[Required]
    public CopyCodeButtonApiDataOtpType $otpType;

    #[Length(min: 0, max: 25)]
    public string $text;
}
