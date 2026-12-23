<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719STTModelProvider;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719CampaignSettings extends DTO
{
    #[Range(min: 1)]
    public int $maxDailyAttemptsPerCampaign;

    #[Range(min: 1)]
    public int $maxDailyAttemptsPerUser;

    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719STTModelProvider $sttModelProvider;
}
