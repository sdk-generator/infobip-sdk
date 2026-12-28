<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{TimelineConditionOccurred, TimelineConditionOperator, TimelineConditionUnits};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class TimelineConditionDto extends DTO
{
    #[Format('int32')]
    public int $end;

    #[Required]
    public TimelineConditionOccurred $occurred;

    #[Required]
    public TimelineConditionOperator $operator;

    #[Format('int32')]
    public int $start;

    public TimelineConditionUnits $units;
}
