<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MobilePushSubscriptionRequest;

use \InfobipSDK\Enums\SimpleMobilePushEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleMobilePushEvents $type;
}
