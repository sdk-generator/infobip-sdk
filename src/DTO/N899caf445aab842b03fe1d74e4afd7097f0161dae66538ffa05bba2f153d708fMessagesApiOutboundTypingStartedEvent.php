<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundTypingStarted2e0dba5fece80c2;
use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundEventType,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fOutboundTypingStartedEventChannel
};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundTypingStartedEvent extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundEventType $event;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fOutboundTypingStartedEventChannel $channel;

    #[Items(min: 1)]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundTypingStarted2e0dba5fece80c2 $destinations;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiEventOptions $options;

    #[Length(min: 1)]
    public string $sender;
}
