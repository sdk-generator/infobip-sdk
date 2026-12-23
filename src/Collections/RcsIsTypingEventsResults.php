<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsIsTypingEvent;
use \TypedArray\TypedCollection;

final class RcsIsTypingEventsResults extends TypedCollection
{
    protected RcsIsTypingEvent $type;
}
