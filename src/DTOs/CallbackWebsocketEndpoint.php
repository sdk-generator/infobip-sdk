<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallbackEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallbackWebsocketEndpoint extends DTO
{
    #[Required]
    public CallbackEndpointType $type;

    public string $identifier;

    #[Length(min: 1)]
    public string $websocketEndpointConfigId;
}
