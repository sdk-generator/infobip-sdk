<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IbResourceCapabilityArray;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class FacebookCoverageInfo extends DTO
{
    public IbResourceCapabilityArray $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $displayName;

    public string $resource;

    public IbResourceType $resourceType;
}
