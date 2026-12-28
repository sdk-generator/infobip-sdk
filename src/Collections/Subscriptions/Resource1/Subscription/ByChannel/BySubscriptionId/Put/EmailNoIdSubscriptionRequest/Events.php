<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\EmailNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleEmailEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleEmailEvents $type;
}
