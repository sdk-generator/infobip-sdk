<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\WhatsAppEvent;
use \TypedArray\TypedCollection;

final class WhatsAppEventRequestEvents extends TypedCollection
{
    protected WhatsAppEvent $type;
}
