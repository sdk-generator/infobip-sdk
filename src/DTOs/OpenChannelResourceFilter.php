<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OpenChannelResourceFilterResourceType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelResourceFilter extends DTO
{
    #[Required]
    public OpenChannelResourceFilterResourceType $resourceType;

    #[Length(min: 1, max: 255)]
    public string $resource;
}
