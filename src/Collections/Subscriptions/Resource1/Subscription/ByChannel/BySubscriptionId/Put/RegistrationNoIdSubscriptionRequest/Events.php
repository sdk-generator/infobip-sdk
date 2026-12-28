<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\RegistrationNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleRegistrationEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleRegistrationEvents $type;
}
