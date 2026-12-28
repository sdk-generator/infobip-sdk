<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\VoiceVideoNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleVoiceVideoEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleVoiceVideoEvents $type;
}
