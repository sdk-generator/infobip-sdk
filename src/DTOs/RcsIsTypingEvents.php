<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsIsTypingEventArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RcsIsTypingEvents extends DTO
{
    #[Required, Format('int32')]
    public int $eventCount;

    #[Required, Format('int32')]
    public int $pendingEventCount;

    #[Required]
    public RcsIsTypingEventArray $results;
}
