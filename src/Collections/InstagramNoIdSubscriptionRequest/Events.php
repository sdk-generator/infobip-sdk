<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InstagramNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SimpleInstagramEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleInstagramEvents $type;
}
