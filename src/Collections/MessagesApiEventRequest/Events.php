<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiEventRequest;

use \InfobipSDK\DTOs\{
    MessagesApiOutboundSeenEvent, MessagesApiOutboundTypingStartedEvent, MessagesApiOutboundTypingStoppedEvent
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    #[Discriminator('event', ['SEEN' => MessagesApiOutboundSeenEvent::class, 'TYPING_STARTED' => MessagesApiOutboundTypingStartedEvent::class, 'TYPING_STOPPED' => MessagesApiOutboundTypingStoppedEvent::class])]
    protected MessagesApiOutboundSeenEvent|MessagesApiOutboundTypingStartedEvent|MessagesApiOutboundTypingStoppedEvent $type;
}
