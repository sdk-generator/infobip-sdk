<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"amount":{"exclusiveMinimum":0}}}')]
final class RcsValidityPeriod extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $amount;

    public ValidityPeriodTimeUnit $timeUnit;
}
