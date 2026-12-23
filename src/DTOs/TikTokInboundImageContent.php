<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TikTokInboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TikTokInboundImageContent extends DTO
{
    public TikTokInboundContentType $type;

    public Context3 $context;

    #[Length(min: 1)]
    public string $conversationId;

    #[Length(min: 1)]
    public string $mediaUrl;

    public TikTokReferral $referral;
}
