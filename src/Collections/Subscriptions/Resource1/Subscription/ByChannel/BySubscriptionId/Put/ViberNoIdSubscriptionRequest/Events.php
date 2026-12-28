<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\ViberNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleViberEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleViberEvents $type;
}
