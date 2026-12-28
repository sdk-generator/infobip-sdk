<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Resources\Post;

use \InfobipSDK\Collections\Resources\Resource1\Resources\Post\ViberResourceInfo\Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class ViberResourceInfo extends DTO
{
    public Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    public string $countryName;

    public string $originalResourceName;

    public string $resource;

    public IbResourceType $resourceType;

    public bool $shared;
}
