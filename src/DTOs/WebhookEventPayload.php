<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class WebhookEventPayload extends DTO
{
    #[Discriminator('type', ['PHONE' => PhoneCallDetails::class, 'ROOM' => RoomCallDetails::class, 'WEBRTC' => WebRtcCallDetails::class])]
    public PhoneCallDetails|RoomCallDetails|WebRtcCallDetails $callDetails;

    public string $callLinkConfigId;

    public string $callLinkId;

    public StringMap $customData;

    public ErrorCode $errorCode;

    public WebhookRecording $recording;
}
