<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ValidationError;
use \TypedArray\TypedCollection;

final class ValidationErrorArray extends TypedCollection
{
    protected ValidationError $type;
}
