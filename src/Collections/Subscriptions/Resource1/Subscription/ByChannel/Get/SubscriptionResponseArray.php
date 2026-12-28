<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Get;

use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Get\SubscriptionResponse;
use \TypedArray\TypedCollection;

final class SubscriptionResponseArray extends TypedCollection
{
    protected SubscriptionResponse $type;
}
