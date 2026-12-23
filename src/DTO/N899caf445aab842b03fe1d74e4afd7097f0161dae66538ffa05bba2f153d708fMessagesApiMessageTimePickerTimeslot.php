<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessageTimePickerTimeslot extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $duration;

    public string $identifier;

    #[Required]
    public string $startTime;
}
