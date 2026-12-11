<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\ResourceType;

/**
 * Used by:
 * - Saas.Resource1.ByResourceType.Import.Post.Path.ResourceType
 * - Saas.Resource1.ByResourceType.ByResourceId.Export.Get.Path.ResourceType
 * - Saas.Resource1.ByResourceType.ByResourceId.Share.Post.Path.ResourceType
 */
enum TypeImportEnum: string
{
    case Bot = 'bot';
}
