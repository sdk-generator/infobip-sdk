<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApiErrorViolation;
use \TypedArray\TypedCollection;

final class ValidationBadResponseSkippableViolations extends TypedCollection
{
    protected ApiErrorViolation $type;
}
