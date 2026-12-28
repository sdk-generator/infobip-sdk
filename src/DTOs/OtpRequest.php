<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PhoneNumberRequest\NumberType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OtpRequest extends DTO
{
    #[Required]
    public string $locale;

    #[Required]
    public NumberType $type;
}
