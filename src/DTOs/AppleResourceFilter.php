<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleResourceFilterResourceType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleResourceFilter extends DTO
{
    #[Required]
    public AppleResourceFilterResourceType $resourceType;

    #[Length(min: 1, max: 255)]
    public string $resource;
}
