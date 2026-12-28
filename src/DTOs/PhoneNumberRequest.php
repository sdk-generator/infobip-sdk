<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PhoneNumberRequest\NumberType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PhoneNumberRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $countryCode;

    #[Required, Length(min: 1)]
    public string $displayName;

    #[Required]
    public string $locale;

    #[Required, Length(min: 1)]
    public string $phoneNumber;

    #[Required]
    public NumberType $type;
}
