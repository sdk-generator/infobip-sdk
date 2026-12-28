<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Post\InstagramSubscriptionRequest;

use \InfobipSDK\Enums\SubscriptionsSimpleInstagramEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SubscriptionsSimpleInstagramEvents $type;
}
