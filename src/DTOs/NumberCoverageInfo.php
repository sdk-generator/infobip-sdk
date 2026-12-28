<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IbResourceCapabilityArray;
use \InfobipSDK\Enums\IbResourceType;
use \InfobipSDK\Enums\NumberResponse\NumberType;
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
