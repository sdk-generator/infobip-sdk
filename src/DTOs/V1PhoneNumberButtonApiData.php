<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\V1PhoneNumberButtonApiDataType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class V1PhoneNumberButtonApiData extends DTO
{
    #[Required, Length(min: 0, max: 25)]
    public string $text;

    public V1PhoneNumberButtonApiDataType $type;

    #[Required, Length(min: 1)]
    public string $phoneNumber;
}
