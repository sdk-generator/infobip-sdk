<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\STTModelProvider;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class CampaignSettings extends DTO
{
    #[Range(min: 1)]
    public int $maxDailyAttemptsPerCampaign;

    #[Range(min: 1)]
    public int $maxDailyAttemptsPerUser;

    public STTModelProvider $sttModelProvider;
}
