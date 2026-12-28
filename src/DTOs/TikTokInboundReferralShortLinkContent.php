<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PrefilledMessageAuditStatusEnum, TikTokInboundContentType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokInboundReferralShortLinkContent extends DTO
{
    public TikTokInboundContentType $type;

    #[Required, Length(min: 1)]
    public string $conversationId;

    public string $prefilledMessage;

    public PrefilledMessageAuditStatusEnum $prefilledMessageAuditStatus;

    public string $ref;
}
