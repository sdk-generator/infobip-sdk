<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post;

use \InfobipSDK\Enums\ReferralSourceType;
use \SDKRuntime\Attributes\{Discriminator, RequestOnly};
use \SDKRuntime\Models\DTO;

final class Referral extends DTO
{
    #[RequestOnly]
    public string $body;

    #[RequestOnly]
    public string $ctwaClickId;

    #[RequestOnly]
    public string $headline;

    #[Discriminator('type', ['IMAGE' => ReferralMediaImage::class, 'VIDEO' => ReferralMediaVideo::class]), RequestOnly]
    public ReferralMediaImage|ReferralMediaVideo $referralMedia;

    #[RequestOnly]
    public string $sourceId;

    #[RequestOnly]
    public ReferralSourceType $sourceType;

    #[RequestOnly]
    public string $sourceUrl;
}
