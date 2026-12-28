<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\KakaoBrandMessageNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SimpleKakaoBrandMessageEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleKakaoBrandMessageEvents $type;
}
