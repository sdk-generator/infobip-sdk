<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiInboundEventType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class MessagesApiInboundTypingStoppedEvent extends DTO
{
    #[Required]
    public MessagesApiInboundEventType $event;

    public string $callbackData;

    #[Wire('channel')]
    public const string CHANNEL = 'APPLE_MB';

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
