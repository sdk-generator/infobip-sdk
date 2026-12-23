<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Location extends DTO
{
    public string $address;

    public float $latitude;

    public float $longitude;
}
