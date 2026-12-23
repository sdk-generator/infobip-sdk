<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{TikTokReferralSourceStatus, TikTokReferralSourceType};
use \SDKRuntime\Models\DTO;

final class TikTokReferral extends DTO
{
    public string $advertiserId;

    public string $creativeId;

    public string $sourceId;

    public string $sourceName;

    public TikTokReferralSourceStatus $sourceStatus;

    public TikTokReferralSourceType $sourceType;

    public string $sourceUrl;

    public string $trackingRef;
}
