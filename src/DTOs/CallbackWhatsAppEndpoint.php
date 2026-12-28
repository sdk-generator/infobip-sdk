<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallbackEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallbackWhatsAppEndpoint extends DTO
{
    #[Required]
    public CallbackEndpointType $type;

    #[Required, Length(min: 1)]
    public string $phoneNumber;
}
