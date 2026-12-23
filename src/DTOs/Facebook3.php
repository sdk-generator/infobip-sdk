<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Facebook3Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Pattern, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class Facebook3 extends DTO
{
    public Facebook3Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $displayName;

    public string $resource;

    public IbResourceType $resourceType;
}
