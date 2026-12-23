<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Permission;
use \TypedArray\TypedCollection;

final class UpdateApiKeyRequestV1Permissions extends TypedCollection
{
    protected Permission $type;
}
