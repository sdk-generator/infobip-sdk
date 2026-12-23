<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallbackWebRtcEndpoint extends DTO
{
    #[Required]
    public CallEndpointType $type;

    public string $displayName;

    #[Length(min: 1)]
    public string $identity;
}
