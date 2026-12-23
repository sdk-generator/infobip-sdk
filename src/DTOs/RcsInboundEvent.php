<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class RcsInboundEvent extends DTO
{
    public string $callbackData;

    public string $campaignReferenceId;

    #[Required]
    public RcsConversationInfo $conversation;

    #[Required]
    public string $integrationType;

    #[Wire('interactionType')]
    public const string INTERACTIONTYPE = 'EVENT';

    public string $keyword;

    #[Required]
    public RcsInboundEventContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public RcsPlatformInfo $platform;

    #[Required]
    public RcsMoEventMessagePrice $price;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
