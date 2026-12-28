<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateNamedBodyParameterArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateNamedBodyContent extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1)]
    public TemplateNamedBodyParameterArray $namedParameters;
}
