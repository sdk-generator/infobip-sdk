<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundDlrChannel;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiDeliveryResult extends DTO
{
    #[Required]
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fInboundDlrChannel $channel;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiContact $contact;

    #[Required]
    public string $destination;

    public string $deviceDetails;

    #[Required]
    public string $doneAt;

    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiDeliveryError $error;

    #[Required]
    public string $event;

    #[Format('int32')]
    public int $mccMnc;

    #[Required, Format('int32')]
    public int $messageCount;

    #[Required]
    public string $messageId;

    #[Format('int32')]
    public int $networkId;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fPlatform $platform;

    #[Required]
    public string $sender;

    #[Required]
    public string $sentAt;

    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiDeliveryStatus $status;
}
