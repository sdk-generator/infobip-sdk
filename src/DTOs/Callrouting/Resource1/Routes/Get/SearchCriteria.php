<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get;

use \InfobipSDK\DTOs\{ApplicationCriteria, PhoneCriteria, SipCriteria, WebRTCCriteria, WhatsAppCriteria};
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class SearchCriteria extends DTO
{
    public string $to;

    #[Discriminator('type', ['APPLICATION' => ApplicationCriteria::class, 'PHONE' => PhoneCriteria::class, 'SIP' => SipCriteria::class, 'WEBRTC' => WebRTCCriteria::class, 'WHATSAPP' => WhatsAppCriteria::class])]
    public ApplicationCriteria|PhoneCriteria|SipCriteria|WebRTCCriteria|WhatsAppCriteria $value;
}
