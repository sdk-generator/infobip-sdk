<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NumberIntelligenceQueryResultResponseNiAttributesSimSwapNetworkInfo extends DTO
{
    public float $simSwapPeriodEndHours;

    public float $simSwapPeriodStartHours;

    public string $simSwapTimestamp;
}
