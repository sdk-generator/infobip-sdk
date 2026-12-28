<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Resources\Post;

use \InfobipSDK\Collections\Resources\Resource1\Resources\Post\OpenChannelResourceInfo\Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Models\DTO;

final class OpenChannelResourceInfo extends DTO
{
    public Capabilities $capabilities;

    public string $resource;

    public IbResourceType $resourceType;
}
