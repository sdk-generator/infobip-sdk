<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AlphanumericCapabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class Alphanumeric extends DTO
{
    public AlphanumericCapabilities $capabilities;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public IbResourceType $resourceType;

    public string $senderName;
}
