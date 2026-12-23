<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PhoneEndpoint extends DTO
{
    public EndpointType $type;

    #[Length(min: 1)]
    public string $phoneNumber;
}
