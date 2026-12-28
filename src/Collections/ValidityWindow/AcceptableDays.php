<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ValidityWindow;

use \InfobipSDK\Enums\DayOfWeek;
use \TypedArray\TypedCollection;

final class AcceptableDays extends TypedCollection
{
    protected DayOfWeek $type;
}
