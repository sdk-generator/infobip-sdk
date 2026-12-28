<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\AgentOsNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SubscriptionsSimpleAgentOsEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SubscriptionsSimpleAgentOsEvents $type;
}
