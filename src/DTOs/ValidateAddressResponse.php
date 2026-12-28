<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmergencyAddress\AddressArray;
use \SDKRuntime\Models\DTO;

final class ValidateAddressResponse extends DTO
{
    public AddressArray $validAddresses;
}
