<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Saas\Resource1\ByResourceType\ByResourceId;

final class Export extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'resourceId',
        'resourceType',
    ];

    public string $resourceId;
    public \InfobipSDK\Enums\ResourceType\TypeImportEnum $resourceType;

    public function __construct(string $resourceId, \InfobipSDK\Enums\ResourceType\TypeImportEnum $resourceType)
    {
        $this->resourceId = $resourceId;
        $this->resourceType = $resourceType;
        $this->validateLevel('request');
    }
}
