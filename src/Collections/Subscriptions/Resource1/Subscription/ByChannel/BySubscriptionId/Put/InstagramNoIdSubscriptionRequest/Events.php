<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\InstagramNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SubscriptionsSimpleInstagramEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SubscriptionsSimpleInstagramEvents $type;
}
