<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApiErrorViolation;
use \TypedArray\TypedCollection;

final class ValidationBadResponseViolations extends TypedCollection
{
    protected ApiErrorViolation $type;
}
