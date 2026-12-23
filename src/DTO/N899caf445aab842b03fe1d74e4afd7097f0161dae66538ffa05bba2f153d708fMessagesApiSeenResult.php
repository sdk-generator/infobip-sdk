<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundSeenChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiSeenResult extends DTO
{
    #[Required]
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundSeenChannel $channel;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiContact $contact;

    #[Required]
    public string $destination;

    #[Required]
    public string $event;

    #[Required]
    public string $messageId;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fPlatform $platform;

    #[Required]
    public string $seenAt;

    #[Required]
    public string $sender;

    #[Required]
    public string $sentAt;
}
