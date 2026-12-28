<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse\NiAttributes\SimSwap;

use \SDKRuntime\Models\DTO;

final class NetworkInfo extends DTO
{
    public float $simSwapPeriodEndHours;

    public float $simSwapPeriodStartHours;

    public string $simSwapTimestamp;
}
