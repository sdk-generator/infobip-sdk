<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ApiFactValueType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateFactApiRequest extends DTO
{
    #[Required, Length(max: 500)]
    public string $description;

    #[Required, Length(max: 100)]
    public string $name;

    #[Required]
    public ApiFactValueType $valueType;
}
