<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\Saas\Resource1\ByResourceType\ByResourceId\Export\Get\PathResourceType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ExportSaasResourcePath extends UriParams
{
    #[Required]
    public string $resourceId;

    #[Required]
    public PathResourceType $resourceType;
}
