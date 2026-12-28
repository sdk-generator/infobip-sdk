<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Beneficiary extends DTO
{
    public string $city;

    #[Wire('country')]
    public const string COUNTRY = 'INDIA';

    #[Required, Length(min: 0, max: 100)]
    public string $firstAddressLine;

    #[Required, Length(min: 0, max: 200)]
    public string $name;

    #[Pattern('^[0-9]{6}$')]
    public string $postalCode;

    #[Length(min: 0, max: 100)]
    public string $secondAddressLine;

    public string $state;
}
