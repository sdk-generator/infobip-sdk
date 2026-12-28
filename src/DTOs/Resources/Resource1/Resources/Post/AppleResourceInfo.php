<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Resources\Post;

use \InfobipSDK\Collections\Resources\Resource1\Resources\Post\AppleResourceInfo\Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleResourceInfo extends DTO
{
    public Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $displayName;

    public string $resource;

    public IbResourceType $resourceType;
}
