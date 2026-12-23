<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsConversationStartedEventsResults;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsConversationStartedEvents extends DTO
{
    #[Required, Format('int32')]
    public int $eventCount;

    #[Required, Format('int32')]
    public int $pendingEventCount;

    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsConversationStartedEventsResults $results;
}
