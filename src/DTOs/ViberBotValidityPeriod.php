<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ViberBotValidityPeriod extends DTO
{
    #[Required, Format('int32')]
    public int $amount;

    public ValidityPeriodTimeUnit $timeUnit;
}
