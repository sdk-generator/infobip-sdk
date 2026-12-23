<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\ResourceType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ResourceIdResourceTypePath extends UriParams
{
    #[Required]
    public string $resourceId;

    #[Required]
    public ResourceType $resourceType;
}
