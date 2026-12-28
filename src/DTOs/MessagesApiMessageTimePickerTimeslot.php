<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageTimePickerTimeslot extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $duration;

    public string $identifier;

    #[Required]
    public string $startTime;
}
