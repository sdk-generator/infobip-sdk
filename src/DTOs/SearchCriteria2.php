<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class SearchCriteria2 extends DTO
{
    public string $to;

    #[Discriminator('type', ['APPLICATION' => ApplicationCriteria::class, 'PHONE' => PhoneCriteria::class, 'SIP' => SipCriteria::class, 'WEBRTC' => WebRTCCriteria::class, 'WHATSAPP' => WhatsAppCriteria::class])]
    public ApplicationCriteria|PhoneCriteria|SipCriteria|WebRTCCriteria|WhatsAppCriteria $value;
}
