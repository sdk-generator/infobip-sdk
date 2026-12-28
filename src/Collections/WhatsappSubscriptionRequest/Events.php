<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WhatsappSubscriptionRequest;

use \InfobipSDK\Enums\SimpleWhatsappEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleWhatsappEvents $type;
}
