<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LineSubscriptionRequest;

use \InfobipSDK\Enums\SimpleInstagramEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleInstagramEvents $type;
}
