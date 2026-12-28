<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GeoLocationInfoWrapper extends DTO
{
    public string $city;

    public string $countryName;
}
