<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NumberResponse;
use \TypedArray\TypedCollection;

final class NumberResponseArray extends TypedCollection
{
    protected NumberResponse $type;
}
