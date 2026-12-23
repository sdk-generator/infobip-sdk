<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\Saas\Resource1\ByResourceType\Import\Post\PathResourceType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ImportSaasResourcePath extends UriParams
{
    #[Required]
    public PathResourceType $resourceType;
}
