<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\EmergencyAddress\Address;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmergencyAddress extends DTO
{
    #[Required]
    public Address $address;

    #[Required]
    public bool $enabled;
}
