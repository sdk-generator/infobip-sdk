<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallRoutingPhoneEndpoint;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RingbackGeneration extends DTO
{
    #[Required]
    public bool $enabled;
}
