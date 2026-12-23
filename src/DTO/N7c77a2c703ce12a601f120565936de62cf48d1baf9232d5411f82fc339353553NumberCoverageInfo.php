<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberCoverageInfoCapabilities;
use \InfobipSDK\Enums\{
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceType,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberType
};
use \SDKRuntime\Attributes\{Pattern, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberCoverageInfo extends DTO
{
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberCoverageInfoCapabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $number;

    public string $numberKey;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberType $numberType;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PlatformDocs $platform;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceType $resourceType;
}
