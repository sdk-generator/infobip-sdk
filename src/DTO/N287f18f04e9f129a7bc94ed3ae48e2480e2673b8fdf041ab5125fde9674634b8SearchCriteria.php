<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SearchCriteria extends DTO
{
    public string $to;

    #[Discriminator('type', ['APPLICATION' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ApplicationCriteria::class, 'PHONE' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8PhoneCriteria::class, 'SIP' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SipCriteria::class, 'WEBRTC' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WebRTCCriteria::class, 'WHATSAPP' => N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WhatsAppCriteria::class])]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ApplicationCriteria|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8PhoneCriteria|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8SipCriteria|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WebRTCCriteria|N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8WhatsAppCriteria $value;
}
