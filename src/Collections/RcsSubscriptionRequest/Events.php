<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RcsSubscriptionRequest;

use \InfobipSDK\Enums\SimpleRcsEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleRcsEvents $type;
}
