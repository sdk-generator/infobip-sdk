<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CopyCodeButtonApiDataOtpType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OneTapButtonApiData extends DTO
{
    #[Required]
    public CopyCodeButtonApiDataOtpType $otpType;

    #[Length(min: 0, max: 25)]
    public string $autofillText;

    #[Required, Length(min: 1)]
    public string $packageName;

    #[Required, Length(min: 11, max: 11)]
    public string $signatureHash;

    #[Length(min: 0, max: 25)]
    public string $text;
}
