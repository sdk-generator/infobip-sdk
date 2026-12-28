<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InboundAddress extends DTO
{
    public string $city;

    public string $country;

    public string $countryCode;

    public string $state;

    public string $street;

    public string $type;

    public string $zip;
}
