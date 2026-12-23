<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PhoneNumberButtonApiDataType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PhoneNumberButtonApiData extends DTO
{
    public PhoneNumberButtonApiDataType $type;

    #[Length(min: 1)]
    public string $phoneNumber;

    #[Length(min: 0, max: 25)]
    public string $text;
}
