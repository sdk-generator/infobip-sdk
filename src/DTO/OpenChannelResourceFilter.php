<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelResourceFilter extends DTO
{
    #[Required]
    public IbResourceType $resourceType;

    #[Length(min: 1, max: 255)]
    public string $resource;
}
