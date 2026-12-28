<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ZaloSubscriptionRequest;

use \InfobipSDK\Enums\SimpleZaloEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleZaloEvents $type;
}
