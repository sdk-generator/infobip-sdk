<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InboundMessageTikTokInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['IMAGE' => TikTokInboundImageContent::class, 'REACTION' => TikTokInboundReactionContent::class, 'REFERRAL_AD' => TikTokInboundReferralAdContent::class, 'REFERRAL_SHORT_LINK' => TikTokInboundReferralShortLinkContent::class, 'SHARE_POST' => TikTokInboundSharePostContent::class, 'TEXT' => TikTokInboundTextContent::class]), Required]
    public TikTokInboundImageContent|TikTokInboundReactionContent|TikTokInboundReferralAdContent|TikTokInboundReferralShortLinkContent|TikTokInboundSharePostContent|TikTokInboundTextContent $message;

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
