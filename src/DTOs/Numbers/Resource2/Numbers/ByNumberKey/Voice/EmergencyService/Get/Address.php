<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyService\Get;

use \InfobipSDK\Enums\Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyService\Get\Direction;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    #[Required, Length(min: 0, max: 50)]
    public string $city;

    #[Required, Length(min: 2, max: 2)]
    public string $countryCode;

    public Direction $direction;

    #[Required, Length(min: 0, max: 100)]
    public string $name;

    #[Required, Length(min: 2, max: 2)]
    public string $stateCode;

    #[Required, Length(min: 0, max: 100)]
    public string $streetName;

    #[Required, Length(min: 0, max: 20)]
    public string $streetNumber;

    public string $suite;

    #[Required, Length(min: 5, max: 10)]
    public string $zipCode;
}
