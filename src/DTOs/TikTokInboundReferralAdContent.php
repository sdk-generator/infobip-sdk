<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TikTokInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokInboundReferralAdContent extends DTO
{
    public TikTokInboundContentType $type;

    public string $adId;

    public string $adName;

    public string $advertiserId;

    #[Required, Length(min: 1)]
    public string $conversationId;

    public string $embedUrl;

    public string $messageMaterialId;
}
