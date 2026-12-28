<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateTextNamedParametersHeaderContent extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1)]
    public string $parameterName;

    #[Required, Length(min: 1)]
    public string $text;
}
