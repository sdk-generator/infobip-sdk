<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WebsocketEndpoint2 extends DTO
{
    public CallEndpointType $type;

    public string $identifier;

    #[Length(min: 1)]
    public string $websocketEndpointConfigId;
}
