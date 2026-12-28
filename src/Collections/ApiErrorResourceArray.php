<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApiErrorResource;
use \TypedArray\TypedCollection;

final class ApiErrorResourceArray extends TypedCollection
{
    protected ApiErrorResource $type;
}
