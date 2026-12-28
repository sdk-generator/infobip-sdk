<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Calls\Get;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebRtcEndpoint extends DTO
{
    public CallEndpointType $type;

    public string $displayName;

    #[Required]
    public string $identity;
}
