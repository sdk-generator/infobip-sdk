<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelCoverageInfoCapabilities;
use \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceType;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelCoverageInfo extends DTO
{
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelCoverageInfoCapabilities $capabilities;

    public string $resource;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceType $resourceType;

    public bool $shared;
}
