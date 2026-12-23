<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\CreateApiKeyRequestPermissionsItem;
use \TypedArray\TypedCollection;

final class CreateApiKeyRequestPermissions extends TypedCollection
{
    protected CreateApiKeyRequestPermissionsItem $type;
}
