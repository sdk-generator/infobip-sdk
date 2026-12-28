<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\CallRoutingPhoneEndpoint\RingbackGeneration;
use \InfobipSDK\Enums\ReceiveUrlDestinationRequest\Endpoint\EndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallRoutingSipEndpoint extends DTO
{
    #[Required]
    public EndpointType $type;

    public StringMap $customHeaders;

    public string $from;

    public RingbackGeneration $ringbackGeneration;

    #[Required, Length(min: 1)]
    public string $sipTrunkId;

    public string $username;
}
