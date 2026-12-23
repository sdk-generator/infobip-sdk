<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\ResourceType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ResourceTypePath extends UriParams
{
    #[Required]
    public ResourceType $resourceType;
}
