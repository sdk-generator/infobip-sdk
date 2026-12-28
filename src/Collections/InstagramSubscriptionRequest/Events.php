<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InstagramSubscriptionRequest;

use \InfobipSDK\Enums\SimpleInstagramEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleInstagramEvents $type;
}
