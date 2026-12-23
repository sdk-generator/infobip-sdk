<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk;
use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class Af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbcVelocitySummaryDetailed extends DTO
{
    #[Format('int32'), NullableField]
    public ?int $count;

    public ?N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffApiRisk $riskLevel;
}
