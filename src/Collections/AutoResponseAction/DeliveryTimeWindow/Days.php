<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AutoResponseAction\DeliveryTimeWindow;

use \InfobipSDK\Enums\DayOfWeek;
use \TypedArray\TypedCollection;

final class Days extends TypedCollection
{
    protected DayOfWeek $type;
}
