<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Unit;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class DurationApiModel extends DTO
{
    #[Required]
    public Unit $unit;

    #[Required, Format('int32'), Range(min: 1)]
    public int $value;
}
