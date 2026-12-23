<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMoEventContent;
use \InfobipSDK\Enums\{InboundMoEventChannel, MessagesApiInboundEventType};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMoEvent extends DTO
{
    #[Required]
    public MessagesApiInboundEventType $event;

    public string $callbackData;

    public string $campaignReferenceId;

    public InboundMoEventChannel $channel;

    public MessagesApiContact $contact;

    public MessagesApiMoEventContent $content;

    public string $destination;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public MessagesApiMoEventMetadata $metadata;

    public string $pairedMessageId;

    public Platform $platform;

    public string $receivedAt;

    public string $sender;
}
