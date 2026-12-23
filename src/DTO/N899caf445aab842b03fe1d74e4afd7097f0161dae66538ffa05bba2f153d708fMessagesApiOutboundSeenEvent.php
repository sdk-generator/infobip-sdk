<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundSeenEventDestinations;
use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundEventType,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fOutboundSeenEventChannel
};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundSeenEvent extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundEventType $event;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fOutboundSeenEventChannel $channel;

    #[Items(min: 1, max: 1)]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiOutboundSeenEventDestinations $destinations;

    #[Length(min: 1)]
    public string $messageId;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiEventOptions $options;

    #[Length(min: 1)]
    public string $sender;
}
