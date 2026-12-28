<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AddressType;
use \SDKRuntime\Models\DTO;

final class AddressContent extends DTO
{
    public string $city;

    public string $country;

    public string $countryCode;

    public string $state;

    public string $street;

    public AddressType $type;

    public string $zip;
}
