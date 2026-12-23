<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\ResourceType2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ResourceIdResourceTypePath extends UriParams
{
    #[Required]
    public string $resourceId;

    #[Required]
    public ResourceType2 $resourceType;
}
