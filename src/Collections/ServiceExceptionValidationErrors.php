<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ValidationError;
use \TypedArray\TypedCollection;

final class ServiceExceptionValidationErrors extends TypedCollection
{
    protected ValidationError $type;
}
