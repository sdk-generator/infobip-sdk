<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ViberNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SimpleViberEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleViberEvents $type;
}
