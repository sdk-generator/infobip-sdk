<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ReceiveUrlDestinationRequest\Endpoint\EndpointType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallRoutingViberEndpoint extends DTO
{
    #[Required]
    public EndpointType $type;

    public string $from;

    public string $phoneNumber;
}
