<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Models\DTO;

final class PhoneEndpoint3 extends DTO
{
    public CallEndpointType $type;

    public string $phoneNumber;
}
