<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{PrefilledMessageAuditStatusEnum, TikTokReferralSourceType};
use \SDKRuntime\Models\DTO;

final class TikTokReferral extends DTO
{
    public string $advertiserId;

    public string $creativeId;

    public string $sourceId;

    public string $sourceName;

    public PrefilledMessageAuditStatusEnum $sourceStatus;

    public TikTokReferralSourceType $sourceType;

    public string $sourceUrl;

    public string $trackingRef;
}
