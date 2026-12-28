<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Resources\Post;

use \InfobipSDK\Collections\Resources\Resource1\Resources\Post\NumberResourceInfo\Capabilities;
use \InfobipSDK\DTOs\PlatformDocs;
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
