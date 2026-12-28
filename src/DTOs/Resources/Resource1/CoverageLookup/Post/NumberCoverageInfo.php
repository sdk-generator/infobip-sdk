<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\CoverageLookup\Post;

use \InfobipSDK\Collections\IbResourceCapabilityArray;
use \InfobipSDK\DTOs\PlatformDocs;
use \InfobipSDK\Enums\IbResourceType;
use \InfobipSDK\Enums\Numbers\Resource1\Numbers\Get\NumberType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class NumberCoverageInfo extends DTO
{
    public IbResourceCapabilityArray $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $number;

    public string $numberKey;

    public NumberType $numberType;

    public PlatformDocs $platform;

    public IbResourceType $resourceType;
}
