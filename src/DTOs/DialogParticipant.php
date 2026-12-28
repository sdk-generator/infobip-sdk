<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\CallLinkStatusWebhook\Post\{PhoneEndpoint, WebRtcEndpoint};
use \InfobipSDK\Enums\{CallDirection, DialogFinalState, ParticipantType};
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class DialogParticipant extends DTO
{
    public string $callId;

    public CallDirection $direction;

    #[Format('int32')]
    public int $duration;

    #[Discriminator('type', ['PHONE' => PhoneEndpoint::class, 'WEBRTC' => WebRtcEndpoint::class])]
    public PhoneEndpoint|WebRtcEndpoint $endpoint;

    public string $joinTime;

    public string $leaveTime;

    #[Format('int32')]
    public int $ringDuration;

    public string $startTime;

    #[Required]
    public DialogFinalState $state;

    public ParticipantType $type;
}
