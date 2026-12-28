<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ApiKeyResponse;

use \InfobipSDK\Enums\Permission;
use \TypedArray\TypedCollection;

final class Permissions extends TypedCollection
{
    protected Permission $type;
}
