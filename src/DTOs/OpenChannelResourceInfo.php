<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OpenChannelResourceInfo\Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Models\DTO;

final class OpenChannelResourceInfo extends DTO
{
    public Capabilities $capabilities;

    public string $resource;

    public IbResourceType $resourceType;
}
