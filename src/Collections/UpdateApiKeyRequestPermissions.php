<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\CreateApiKeyRequestPermissionsItem;
use \TypedArray\TypedCollection;

final class UpdateApiKeyRequestPermissions extends TypedCollection
{
    protected CreateApiKeyRequestPermissionsItem $type;
}
