<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelCoverageKey extends DTO
{
    #[Required]
    public IbResourceType $resourceType;

    public string $displayName;

    #[Required, Length(min: 0, max: 255)]
    public string $resource;
}
