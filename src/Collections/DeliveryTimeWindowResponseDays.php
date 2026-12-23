<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\DeliveryDay;
use \TypedArray\TypedCollection;

final class DeliveryTimeWindowResponseDays extends TypedCollection
{
    protected DeliveryDay $type;
}
