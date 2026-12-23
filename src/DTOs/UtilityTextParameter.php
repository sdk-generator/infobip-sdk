<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UtilityTextParameter extends DTO
{
    #[Required, Length(min: 0, max: 2048)]
    public string $parameterName;

    #[Required, Length(min: 0, max: 2048)]
    public string $text;
}
