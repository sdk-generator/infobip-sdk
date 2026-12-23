<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsImporterAddress extends DTO
{
    public string $city;

    public string $countryCode;

    public string $firstAddressLine;

    public string $postalCode;

    public string $secondAddressLine;

    public string $zoneCode;
}
