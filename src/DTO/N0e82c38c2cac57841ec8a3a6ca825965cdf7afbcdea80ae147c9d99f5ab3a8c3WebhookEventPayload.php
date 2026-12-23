<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N0e82c38c2cac57841ec8a3a6ca825965cdf7afbcdea80ae147c9d99f5ab3a8c3WebhookEventPayload extends DTO
{
    #[Discriminator('type', ['PHONE' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14PhoneCallDetails::class, 'ROOM' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RoomCallDetails::class, 'WEBRTC' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebRtcCallDetails::class])]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14PhoneCallDetails|N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14RoomCallDetails|N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebRtcCallDetails $callDetails;

    public string $callLinkConfigId;

    public string $callLinkId;

    public StringMap $customData;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ErrorCode $errorCode;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14WebhookRecording $recording;
}
