<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NumberLookupSubscriptionRequest;

use \InfobipSDK\Enums\SimpleNumberLookupEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleNumberLookupEvents $type;
}
