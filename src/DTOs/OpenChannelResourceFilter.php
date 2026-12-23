<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ResourceType2;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelResourceFilter extends DTO
{
    #[Required]
    public ResourceType2 $resourceType;

    #[Length(min: 1, max: 255)]
    public string $resource;
}
