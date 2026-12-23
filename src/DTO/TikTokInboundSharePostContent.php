<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\TikTokInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TikTokInboundSharePostContent extends DTO
{
    public TikTokInboundContentType $type;

    public Context3 $context;

    #[Length(min: 1)]
    public string $conversationId;

    #[Length(min: 1)]
    public string $embedUrl;

    public TikTokReferral $referral;
}
