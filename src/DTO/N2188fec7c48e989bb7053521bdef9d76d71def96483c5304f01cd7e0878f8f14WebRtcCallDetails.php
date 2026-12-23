<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DestinationType,
    N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14HangupSource
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebRtcCallDetails extends DTO
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DestinationType $type;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DialogParticipant $callee;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14DialogParticipant $caller;

    #[Length(max: 128)]
    public string $dialogId;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14HangupSource $hangupSource;
}
