<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmergencyAddress extends DTO
{
    #[Required]
    public Address3 $address;

    #[Required]
    public bool $enabled;
}
