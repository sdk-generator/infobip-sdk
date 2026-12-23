<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\WhatsAppEvent;
use \TypedArray\TypedCollection;

final class WhatsAppEventRequestEvents extends TypedCollection
{
    protected WhatsAppEvent $type;
}
