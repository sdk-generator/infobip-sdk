<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ConferenceParticipant;

use \InfobipSDK\Enums\CallLinkStatusWebhook\Endpoint\EndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PhoneEndpoint extends DTO
{
    public EndpointType $type;

    #[Required, Length(min: 1)]
    public string $phoneNumber;
}
