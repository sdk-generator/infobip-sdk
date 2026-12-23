<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsDescriptiveAmount extends DTO
{
    #[Length(min: 0, max: 60)]
    public string $description;

    #[Required, Format('int32'), Range(min: 0)]
    public int $value;
}
