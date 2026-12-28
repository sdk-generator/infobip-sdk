<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{InboundTypingStartedChannel, MessagesApiInboundEventType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiInboundTypingStartedEvent extends DTO
{
    #[Required]
    public MessagesApiInboundEventType $event;

    public string $callbackData;

    #[Required]
    public InboundTypingStartedChannel $channel;

    #[Required]
    public string $destination;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    public Platform $platform;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;
}
