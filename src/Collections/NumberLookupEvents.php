<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event11;
use \TypedArray\TypedCollection;

final class NumberLookupEvents extends TypedCollection
{
    protected Event11 $type;
}
