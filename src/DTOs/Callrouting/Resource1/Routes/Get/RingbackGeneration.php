<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RingbackGeneration extends DTO
{
    #[Required]
    public bool $enabled;
}
