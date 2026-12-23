<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ConferenceFinalState,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ParticipantType
};
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ConferenceParticipant extends DTO
{
    public string $callId;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    #[Format('int32')]
    public int $duration;

    #[Discriminator('type', ['PHONE' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14PhoneEndpoint::class, 'WEBRTC' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebRtcEndpoint::class])]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14PhoneEndpoint|N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebRtcEndpoint $endpoint;

    public string $joinTime;

    public string $leaveTime;

    #[Format('int32')]
    public int $ringDuration;

    public string $startTime;

    #[Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ConferenceFinalState $state;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ParticipantType $type;
}
