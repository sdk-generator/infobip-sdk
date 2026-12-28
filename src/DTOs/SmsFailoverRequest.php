<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Ott\Rcs\Resource1\Message\Post\Regional;
use \InfobipSDK\Enums\TimeUnitValueRange;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class SmsFailoverRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $from;

    public Regional $regional;

    #[Required, Length(min: 1)]
    public string $text;

    #[Format('int32')]
    public int $validityPeriod;

    public TimeUnitValueRange $validityPeriodTimeUnit;
}
