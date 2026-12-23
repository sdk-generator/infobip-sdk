<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ViberResourceFilterResourceType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ViberResourceFilter extends DTO
{
    #[Required]
    public ViberResourceFilterResourceType $resourceType;

    #[Length(min: 1, max: 255)]
    public string $resource;
}
