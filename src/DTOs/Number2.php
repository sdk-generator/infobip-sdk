<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Number2Capabilities;
use \InfobipSDK\Enums\{IbResourceType, NumberTypeResourceMoDocs};
use \SDKRuntime\Attributes\{Pattern, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class Number2 extends DTO
{
    public Number2Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $number;

    public string $numberKey;

    public NumberTypeResourceMoDocs $numberType;

    public PlatformDocs $platform;

    public IbResourceType $resourceType;
}
