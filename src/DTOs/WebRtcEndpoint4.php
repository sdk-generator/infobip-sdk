<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Models\DTO;

final class WebRtcEndpoint4 extends DTO
{
    public CallEndpointType $type;

    public string $displayName;

    public string $identity;
}
