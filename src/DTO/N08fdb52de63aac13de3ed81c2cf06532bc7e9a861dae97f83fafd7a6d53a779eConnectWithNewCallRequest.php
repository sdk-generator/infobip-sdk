<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eConnectWithNewCallRequest extends DTO
{
    #[Required]
    public N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eActionCallRequest $callRequest;

    public N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ActionConferenceRequest $conferenceRequest;

    public bool $connectOnEarlyMedia;

    public N2dac378b25c8dcf450b0618ee8c5fb6fb461154cc6b53aedfd327a01e576875eRingbackGeneration $ringbackGeneration;
}
