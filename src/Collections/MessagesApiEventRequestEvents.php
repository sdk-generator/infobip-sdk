<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    MessagesApiOutboundSeenEvent, MessagesApiOutboundTypingStartedEvent, MessagesApiOutboundTypingStoppedEvent
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class MessagesApiEventRequestEvents extends TypedCollection
{
    #[Discriminator('event', ['SEEN' => MessagesApiOutboundSeenEvent::class, 'TYPING_STARTED' => MessagesApiOutboundTypingStartedEvent::class, 'TYPING_STOPPED' => MessagesApiOutboundTypingStoppedEvent::class])]
    protected MessagesApiOutboundSeenEvent|MessagesApiOutboundTypingStartedEvent|MessagesApiOutboundTypingStoppedEvent $type;
}
