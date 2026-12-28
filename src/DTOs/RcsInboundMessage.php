<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsMessageInteractionType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RcsInboundMessage extends DTO
{
    public string $callbackData;

    public string $campaignReferenceId;

    #[Required]
    public RcsConversationInfo $conversation;

    #[Required]
    public string $integrationType;

    #[Required]
    public RcsMessageInteractionType $interactionType;

    public string $keyword;

    #[Required]
    public RcsInboundMessageContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public RcsPlatformInfo $platform;

    #[Required]
    public RcsMoMessagePrice $price;

    #[Required, Format('int32')]
    public int $rcsCount;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
