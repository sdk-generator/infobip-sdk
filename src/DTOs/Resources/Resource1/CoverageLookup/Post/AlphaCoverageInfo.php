<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\CoverageLookup\Post;

use \InfobipSDK\Collections\IbResourceCapabilityArray;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AlphaCoverageInfo extends DTO
{
    public IbResourceCapabilityArray $capabilities;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public IbResourceType $resourceType;

    public string $senderName;
}
