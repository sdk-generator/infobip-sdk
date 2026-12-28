<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CatalogButtonApiDataType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PhoneNumberButtonApiData extends DTO
{
    public CatalogButtonApiDataType $type;

    #[Required, Length(min: 1)]
    public string $phoneNumber;

    #[Required, Length(min: 0, max: 25)]
    public string $text;
}
