<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\ZaloNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleZaloEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleZaloEvents $type;
}
