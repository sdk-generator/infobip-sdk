<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberCapabilities;
use \InfobipSDK\Enums\{IbResourceType, NumberType2};
use \SDKRuntime\Attributes\{Pattern, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class Number extends DTO
{
    public NumberCapabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $number;

    public string $numberKey;

    public NumberType2 $numberType;

    public PlatformDocs $platform;

    public IbResourceType $resourceType;
}
