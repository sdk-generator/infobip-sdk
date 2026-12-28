<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TemplateParameterType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TemplateParameter extends DTO
{
    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 1, max: 20)]
    public string $name;

    #[Required, Length(min: 1, max: 200)]
    public string $sampleValue;

    #[Required]
    public TemplateParameterType $type;
}
