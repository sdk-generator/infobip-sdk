<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallingPermissionActionLimit;
use \TypedArray\TypedCollection;

final class CallingPermissionActionLimitArray extends TypedCollection
{
    protected CallingPermissionActionLimit $type;
}
