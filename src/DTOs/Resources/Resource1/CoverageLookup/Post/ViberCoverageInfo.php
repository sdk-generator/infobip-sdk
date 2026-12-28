<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\CoverageLookup\Post;

use \InfobipSDK\Collections\IbResourceCapabilityArray;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class ViberCoverageInfo extends DTO
{
    public IbResourceCapabilityArray $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $originalResourceName;

    public string $resource;

    public IbResourceType $resourceType;

    public bool $shared;
}
