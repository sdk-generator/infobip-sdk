<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\CallRoutingPhoneEndpoint\RingbackGeneration;
use \InfobipSDK\Enums\ReceiveUrlDestinationRequest\Endpoint\EndpointType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallRoutingWhatsAppEndpoint extends DTO
{
    #[Required]
    public EndpointType $type;

    public string $bsuid;

    public string $displayName;

    public string $from;

    public string $phoneNumber;

    public RingbackGeneration $ringbackGeneration;
}
