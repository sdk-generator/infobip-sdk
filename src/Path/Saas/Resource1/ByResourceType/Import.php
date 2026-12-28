<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Saas\Resource1\ByResourceType;

use \InfobipSDK\Enums\Saas\Resource1\ByResourceType\Import\PathResourceType;
use \SDKRuntime\Request\UriParams;

final class Import extends UriParams
{
    public PathResourceType $resourceType;
}
