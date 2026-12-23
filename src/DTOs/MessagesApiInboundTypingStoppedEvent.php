<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{InboundTypingStoppedChannel, MessagesApiInboundEventType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiInboundTypingStoppedEvent extends DTO
{
    #[Required]
    public MessagesApiInboundEventType $event;

    public string $callbackData;

    public InboundTypingStoppedChannel $channel;

    public string $destination;

    public string $messageId;

    public string $pairedMessageId;

    public Platform $platform;

    public string $receivedAt;

    public string $sender;
}
