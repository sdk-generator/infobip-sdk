<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MessagesApi\Resource1\Events\Post;

use \InfobipSDK\Enums\ValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ValidityPeriod extends DTO
{
    #[Required, Format('int32'), Range(min: 1)]
    public int $amount;

    public ValidityPeriodTimeUnit $timeUnit;
}
