<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5TemplateParameterType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5TemplateParameter extends DTO
{
    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 1, max: 20)]
    public string $name;

    #[Required, Length(min: 1, max: 200)]
    public string $sampleValue;

    #[Required]
    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5TemplateParameterType $type;
}
