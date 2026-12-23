<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\DayOfWeek;
use \TypedArray\TypedCollection;

final class DeliveryTimeWindowResponseDays extends TypedCollection
{
    protected DayOfWeek $type;
}
