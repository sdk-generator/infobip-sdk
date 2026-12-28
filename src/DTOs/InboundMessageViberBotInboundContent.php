<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageViberBotInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['CONVERSATION_STARTED' => ViberBotInboundConversationStartedContent::class, 'DELIVERED' => ViberBotInboundDeliveredContent::class, 'MESSAGE' => ViberBotInboundMessageContent::class, 'SUBSCRIBED' => ViberBotInboundSubscribedContent::class, 'UNSUBSCRIBED' => ViberBotInboundUnsubscribedContent::class]), Required]
    public ViberBotInboundConversationStartedContent|ViberBotInboundDeliveredContent|ViberBotInboundMessageContent|ViberBotInboundSubscribedContent|ViberBotInboundUnsubscribedContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public MessagePrice $price;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
