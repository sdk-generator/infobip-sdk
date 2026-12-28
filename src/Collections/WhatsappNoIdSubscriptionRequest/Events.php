<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsappNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SimpleWhatsappEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleWhatsappEvents $type;
}
