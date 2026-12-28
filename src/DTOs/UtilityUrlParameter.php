<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\UtilityButtonParameterType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UtilityUrlParameter extends DTO
{
    #[Required]
    public UtilityButtonParameterType $type;

    #[Required, Length(min: 0, max: 2048)]
    public string $url;
}
