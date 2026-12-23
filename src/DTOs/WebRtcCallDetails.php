<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{DestinationType, HangupSource};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WebRtcCallDetails extends DTO
{
    public DestinationType $type;

    public DialogParticipant $callee;

    public DialogParticipant $caller;

    #[Length(max: 128)]
    public string $dialogId;

    public HangupSource $hangupSource;
}
