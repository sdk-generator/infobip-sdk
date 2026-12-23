<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateNamedBodyContentNamedParameters;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class TemplateNamedBodyContent extends DTO
{
    #[Required]
    public string $type;

    #[Items(min: 1)]
    public TemplateNamedBodyContentNamedParameters $namedParameters;
}
