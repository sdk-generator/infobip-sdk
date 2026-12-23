<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsConversationStartedEventsResults;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RcsConversationStartedEvents extends DTO
{
    #[Required, Format('int32')]
    public int $eventCount;

    #[Required, Format('int32')]
    public int $pendingEventCount;

    #[Required]
    public RcsConversationStartedEventsResults $results;
}
