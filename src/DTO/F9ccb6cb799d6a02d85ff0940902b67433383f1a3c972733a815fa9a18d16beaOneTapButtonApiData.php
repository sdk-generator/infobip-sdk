<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\OtpType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaOneTapButtonApiData extends DTO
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
