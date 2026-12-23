<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\AllowedDay;
use \TypedArray\TypedCollection;

final class AllowedTimeWindowDays extends TypedCollection
{
    protected AllowedDay $type;
}
