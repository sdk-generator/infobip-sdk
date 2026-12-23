<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Permissions;
use \TypedArray\TypedCollection;

final class CreateApiKeyRequestPermissions extends TypedCollection
{
    protected Permissions $type;
}
