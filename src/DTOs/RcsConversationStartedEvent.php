<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RcsConvStartedTrafficType, RcsConversationDirection};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsConversationStartedEvent extends DTO
{
    #[Required]
    public RcsConversationStartedInfo $conversation;

    #[Required]
    public RcsConversationDirection $direction;

    #[Required]
    public RcsConversationStartedEventContent $event;

    #[Required]
    public string $messageId;

    #[Required]
    public Platform $platform;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;

    public RcsConvStartedTrafficType $trafficType;
}
