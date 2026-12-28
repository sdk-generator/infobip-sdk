<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Calls\Get;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Models\DTO;

final class WhatsAppEndpoint extends DTO
{
    public CallEndpointType $type;

    public string $bsuid;

    public string $displayName;

    public string $phoneNumber;
}
