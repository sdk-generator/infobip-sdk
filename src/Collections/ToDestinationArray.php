<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ToDestination;
use \TypedArray\TypedCollection;

final class ToDestinationArray extends TypedCollection
{
    protected ToDestination $type;
}
