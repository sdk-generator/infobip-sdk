<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RingbackGeneration2 extends DTO
{
    #[Required]
    public bool $enabled;
}
