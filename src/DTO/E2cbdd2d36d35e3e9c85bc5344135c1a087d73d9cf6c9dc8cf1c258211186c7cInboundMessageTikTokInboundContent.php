<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cInboundMessageTikTokInboundContent extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public string $callbackData;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required]
    public string $integrationType;

    public string $keyword;

    #[Discriminator('type', ['IMAGE' => E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundImageContent::class, 'REACTION' => E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundReactionContent::class, 'REFERRAL_AD' => E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundReferralAdContent::class, 'REFERRAL_SHORT_LINK' => E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundReferralShortLinkContent::class, 'SHARE_POST' => E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundSharePostContent::class, 'TEXT' => E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundTextContent::class]), Required]
    public E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundImageContent|E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundReactionContent|E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundReferralAdContent|E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundReferralShortLinkContent|E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundSharePostContent|E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cTikTokInboundTextContent $message;

    #[Required]
    public string $messageId;

    public string $pairedMessageId;

    #[Required]
    public E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cMessagePrice $price;

    #[Required]
    public string $receivedAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $to;
}
