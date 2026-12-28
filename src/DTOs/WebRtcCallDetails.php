<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Destination\DestinationType;
use \InfobipSDK\Enums\WebRtcCallDetails\HangupSource;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebRtcCallDetails extends DTO
{
    public DestinationType $type;

    #[Required]
    public DialogParticipant $callee;

    #[Required]
    public DialogParticipant $caller;

    #[Length(max: 128)]
    public string $dialogId;

    public HangupSource $hangupSource;
}
