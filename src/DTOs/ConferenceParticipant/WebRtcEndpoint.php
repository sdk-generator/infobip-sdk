<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ConferenceParticipant;

use \InfobipSDK\Enums\CallLinkStatusWebhook\Endpoint\EndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebRtcEndpoint extends DTO
{
    public EndpointType $type;

    public string $displayName;

    #[Required, Length(min: 1)]
    public string $identity;
}
