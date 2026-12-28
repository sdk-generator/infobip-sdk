<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\CoverageLookup\Post;

use \InfobipSDK\Collections\IbResourceCapabilityArray;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Models\DTO;

final class OpenChannelCoverageInfo extends DTO
{
    public IbResourceCapabilityArray $capabilities;

    public string $resource;

    public IbResourceType $resourceType;

    public bool $shared;
}
