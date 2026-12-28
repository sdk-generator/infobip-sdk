<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyService\Get\AddressArray;
use \SDKRuntime\Models\DTO;

final class ValidateAddressResponse extends DTO
{
    public AddressArray $validAddresses;
}
