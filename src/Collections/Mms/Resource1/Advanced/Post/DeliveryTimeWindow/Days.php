<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Mms\Resource1\Advanced\Post\DeliveryTimeWindow;

use \InfobipSDK\Enums\DeliveryDay;
use \TypedArray\TypedCollection;

final class Days extends TypedCollection
{
    protected DeliveryDay $type;
}
