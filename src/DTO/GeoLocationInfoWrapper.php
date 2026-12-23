<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GeoLocationInfoWrapper extends DTO
{
    public string $city;

    public string $countryName;
}
