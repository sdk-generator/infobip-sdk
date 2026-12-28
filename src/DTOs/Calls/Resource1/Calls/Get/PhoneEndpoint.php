<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Calls\Get;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PhoneEndpoint extends DTO
{
    public CallEndpointType $type;

    #[Required]
    public string $phoneNumber;
}
