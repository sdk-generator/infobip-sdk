<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OtpType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OneTapButtonApiData extends DTO
{
    #[Required]
    public OtpType $otpType;

    #[Length(min: 0, max: 25)]
    public string $autofillText;

    #[Length(min: 1)]
    public string $packageName;

    #[Length(min: 11, max: 11)]
    public string $signatureHash;

    #[Length(min: 0, max: 25)]
    public string $text;
}
