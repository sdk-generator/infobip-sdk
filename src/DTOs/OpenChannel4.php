<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OpenChannel4Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class OpenChannel4 extends DTO
{
    public OpenChannel4Capabilities $capabilities;

    public string $resource;

    public IbResourceType $resourceType;
}
