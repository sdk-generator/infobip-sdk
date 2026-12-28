<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PublicSipTrunkServiceAddress extends DTO
{
    public string $city;

    public PublicCountry $country;

    public string $id;

    public string $name;

    public string $postCode;

    public PublicRegion $region;

    public string $street;

    public string $suite;
}
