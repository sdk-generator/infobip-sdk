<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OccurrenceConditionOperation;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class OccurrenceConditionDto extends DTO
{
    #[Required]
    public OccurrenceConditionOperation $operation;

    #[Required, Format('int32')]
    public int $times;
}
