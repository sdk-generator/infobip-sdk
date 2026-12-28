<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\UpdateApiKeyRequestV1;

use \InfobipSDK\Enums\Permission;
use \TypedArray\TypedCollection;

final class Permissions extends TypedCollection
{
    protected Permission $type;
}
