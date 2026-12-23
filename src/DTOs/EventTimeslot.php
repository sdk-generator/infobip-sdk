<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class EventTimeslot extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $duration;

    #[Required, Length(min: 1)]
    public string $identifier;

    #[Required]
    public string $startTime;
}
