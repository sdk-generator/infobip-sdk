<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsConversationStartedEvent;
use \TypedArray\TypedCollection;

final class RcsConversationStartedEventsResults extends TypedCollection
{
    protected RcsConversationStartedEvent $type;
}
