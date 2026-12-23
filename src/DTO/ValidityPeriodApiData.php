<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ValidityPeriodApiData extends DTO
{
    #[Required, Format('int32')]
    public int $amount;

    public ValidityPeriodTimeUnit $timeUnit;
}
