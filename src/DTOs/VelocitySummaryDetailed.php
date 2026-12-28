<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RiskLevel;
use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class VelocitySummaryDetailed extends DTO
{
    #[Format('int32'), NullableField]
    public ?int $count;

    public ?RiskLevel $riskLevel;
}
