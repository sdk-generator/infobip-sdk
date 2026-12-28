<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class SmsFailover extends DTO
{
    #[Required, Length(min: 1, max: 24)]
    public string $from;

    #[Required, Length(min: 1, max: 4096)]
    public string $text;

    #[Format('int32')]
    public int $validityPeriod;

    public ValidityPeriodTimeUnit $validityPeriodTimeUnit;
}
