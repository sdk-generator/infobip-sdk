<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Permissions;
use \TypedArray\TypedCollection;

final class UpdateApiKeyRequestPermissions extends TypedCollection
{
    protected Permissions $type;
}
