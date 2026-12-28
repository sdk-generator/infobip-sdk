<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\NumberLookupNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleNumberLookupEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleNumberLookupEvents $type;
}
