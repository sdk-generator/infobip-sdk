<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Sms\Resource3\Messages\Post\DeliveryTimeWindow;

use \InfobipSDK\Enums\DeliveryDay;
use \TypedArray\TypedCollection;

final class Days extends TypedCollection
{
    protected DeliveryDay $type;
}
