<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Post\KakaoAlimSubscriptionRequest;

use \InfobipSDK\Enums\SubscriptionsSimpleKakaoAlimEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SubscriptionsSimpleKakaoAlimEvents $type;
}
