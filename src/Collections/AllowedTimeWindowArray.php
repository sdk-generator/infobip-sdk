<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AllowedTimeWindow;
use \TypedArray\TypedCollection;

final class AllowedTimeWindowArray extends TypedCollection
{
    protected AllowedTimeWindow $type;
}
