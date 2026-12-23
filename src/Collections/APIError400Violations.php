<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\APIErrorViolations;
use \TypedArray\TypedCollection;

final class APIError400Violations extends TypedCollection
{
    protected APIErrorViolations $type;
}
