<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallingPermissionActionLimit;
use \TypedArray\TypedCollection;

final class CallingPermissionActionLimits extends TypedCollection
{
    protected CallingPermissionActionLimit $type;
}
