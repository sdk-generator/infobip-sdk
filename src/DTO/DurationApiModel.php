<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class DurationApiModel extends DTO
{
    #[Required]
    public ValidityPeriodTimeUnit $unit;

    #[Required, Format('int32'), Range(min: 1)]
    public int $value;
}
