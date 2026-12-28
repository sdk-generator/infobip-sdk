<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LineMessage\DeliveryTimeWindow;

use \InfobipSDK\Enums\DeliveryDay;
use \TypedArray\TypedCollection;

final class Days extends TypedCollection
{
    protected DeliveryDay $type;
}
