<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WebRtcEndpoint3 extends DTO
{
    public CallEndpointType $type;

    public string $displayName;

    #[Length(min: 1)]
    public string $identity;
}
