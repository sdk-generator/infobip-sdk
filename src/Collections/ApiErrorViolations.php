<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApiErrorViolation;
use \TypedArray\TypedCollection;

final class ApiErrorViolations extends TypedCollection
{
    protected ApiErrorViolation $type;
}
