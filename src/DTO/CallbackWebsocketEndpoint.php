<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallbackWebsocketEndpoint extends DTO
{
    #[Required]
    public CallEndpointType $type;

    public string $identifier;

    #[Length(min: 1)]
    public string $websocketEndpointConfigId;
}
