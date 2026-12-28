<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ReceiveUrlDestinationRequest\Endpoint\EndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebRTCEndpoint extends DTO
{
    #[Required]
    public EndpointType $type;

    #[Length(min: 1)]
    public string $identity;
}
