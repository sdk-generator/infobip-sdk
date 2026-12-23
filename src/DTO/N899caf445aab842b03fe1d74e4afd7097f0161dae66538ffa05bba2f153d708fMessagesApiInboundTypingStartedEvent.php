<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundTypingStartedChannel,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiInboundEventType
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiInboundTypingStartedEvent extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiInboundEventType $event;

    public string $callbackData;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundTypingStartedChannel $channel;

    public string $destination;

    public string $messageId;

    public string $pairedMessageId;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fPlatform $platform;

    public string $receivedAt;

    public string $sender;
}
