<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class WhatsAppEndpoint extends DTO
{
    public CallEndpointType $type;

    #[Length(min: 1)]
    public string $phoneNumber;
}
