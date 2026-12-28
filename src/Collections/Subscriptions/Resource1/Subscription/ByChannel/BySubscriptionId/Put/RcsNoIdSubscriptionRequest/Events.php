<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\RcsNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleRcsEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleRcsEvents $type;
}
