<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberResourceInfo\Capabilities;
use \InfobipSDK\Enums\{IbResourceType, NumberTypeResourceMoDocs};
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class NumberResourceInfo extends DTO
{
    public Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $number;

    public string $numberKey;

    public NumberTypeResourceMoDocs $numberType;

    public PlatformDocs $platform;

    public IbResourceType $resourceType;
}
