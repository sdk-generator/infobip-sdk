<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiIncomingMessageResponse;

use \InfobipSDK\DTOs\{MessagesApiInboundTypingStartedEvent, MessagesApiInboundTypingStoppedEvent, MessagesApiMoEvent};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    #[Discriminator('event', ['MO' => MessagesApiMoEvent::class, 'TYPING_STARTED' => MessagesApiInboundTypingStartedEvent::class, 'TYPING_STOPPED' => MessagesApiInboundTypingStoppedEvent::class])]
    protected MessagesApiInboundTypingStartedEvent|MessagesApiInboundTypingStoppedEvent|MessagesApiMoEvent $type;
}
