<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\UtilityButtonParameterType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UtilityPostbackParameter extends DTO
{
    #[Required]
    public UtilityButtonParameterType $type;

    #[Required, Length(min: 0, max: 4000)]
    public string $payload;
}
