<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ValidationDestination;
use \TypedArray\TypedCollection;

final class ValidationDestinationArray extends TypedCollection
{
    protected ValidationDestination $type;
}
