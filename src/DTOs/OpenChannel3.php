<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OpenChannel3Capabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"capabilities":{"uniqueItems":true}}}')]
final class OpenChannel3 extends DTO
{
    public OpenChannel3Capabilities $capabilities;

    public string $resource;

    public IbResourceType $resourceType;

    public bool $shared;
}
