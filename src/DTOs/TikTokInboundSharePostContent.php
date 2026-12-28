<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveInboundTiktokMessages\Post\Context;
use \InfobipSDK\Enums\TikTokInboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokInboundSharePostContent extends DTO
{
    public TikTokInboundContentType $type;

    public Context $context;

    #[Required, Length(min: 1)]
    public string $conversationId;

    #[Required, Length(min: 1)]
    public string $embedUrl;

    public TikTokReferral $referral;
}
