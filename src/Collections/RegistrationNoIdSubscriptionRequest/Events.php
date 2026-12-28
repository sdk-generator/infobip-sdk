<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RegistrationNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SimpleRegistrationEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleRegistrationEvents $type;
}
