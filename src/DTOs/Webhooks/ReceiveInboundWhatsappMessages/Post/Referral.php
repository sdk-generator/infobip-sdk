<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundWhatsappMessages\Post;

use \InfobipSDK\Enums\ReferralSourceType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class Referral extends DTO
{
    public string $body;

    public string $ctwaClickId;

    public string $headline;

    #[Discriminator('type', ['IMAGE' => ReferralMediaImage::class, 'VIDEO' => ReferralMediaVideo::class])]
    public ReferralMediaImage|ReferralMediaVideo $referralMedia;

    public string $sourceId;

    #[Required]
    public ReferralSourceType $sourceType;

    #[Required, Length(min: 1)]
    public string $sourceUrl;
}
