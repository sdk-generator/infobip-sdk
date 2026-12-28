<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMoEvent\Content;
use \InfobipSDK\Enums\{InboundMoEventChannel, MessagesApiInboundEventType};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEvent extends DTO
{
    #[Required]
    public MessagesApiInboundEventType $event;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Required]
    public InboundMoEventChannel $channel;

    public MessagesApiContact $contact;

    #[Required]
    public Content $content;

    #[Required]
    public string $destination;

    #[Required, Format('int32')]
    public int $messageCount;

    #[Required]
    public string $messageId;

    public MessagesApiMoEventMetadata $metadata;

    public string $pairedMessageId;

    public Platform $platform;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;
}
