<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ValidateAddressResponseValidAddresses;
use \SDKRuntime\Models\DTO;

final class ValidateAddressResponse extends DTO
{
    public ValidateAddressResponseValidAddresses $validAddresses;
}
