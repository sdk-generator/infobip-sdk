<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ApiRisk;
use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class VelocitySummaryDetailed extends DTO
{
    #[Format('int32'), NullableField]
    public ?int $count;

    public ?ApiRisk $riskLevel;
}
