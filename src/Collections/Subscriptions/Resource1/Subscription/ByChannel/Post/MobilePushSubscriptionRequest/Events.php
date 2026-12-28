<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Post\MobilePushSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleMobilePushEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleMobilePushEvents $type;
}
