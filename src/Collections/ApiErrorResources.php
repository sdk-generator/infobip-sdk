<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApiErrorResource;
use \TypedArray\TypedCollection;

final class ApiErrorResources extends TypedCollection
{
    protected ApiErrorResource $type;
}
