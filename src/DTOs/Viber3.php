<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Viber3Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Pattern, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class Viber3 extends DTO
{
    public Viber3Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $originalResourceName;

    public string $resource;

    public IbResourceType $resourceType;

    public bool $shared;
}
