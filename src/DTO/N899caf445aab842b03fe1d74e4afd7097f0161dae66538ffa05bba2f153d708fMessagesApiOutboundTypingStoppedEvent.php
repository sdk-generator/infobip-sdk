<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundTypingStoppe2a1865451de86d55;
use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundTypingStoppedChannel,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundEventType
};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundTypingStoppedEvent extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundEventType $event;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundTypingStoppedChannel $channel;

    #[Items(min: 1)]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundTypingStoppe2a1865451de86d55 $destinations;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiEventOptions $options;

    #[Length(min: 1)]
    public string $sender;
}
