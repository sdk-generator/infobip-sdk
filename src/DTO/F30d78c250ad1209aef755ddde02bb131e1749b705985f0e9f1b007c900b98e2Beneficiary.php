<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Beneficiary extends DTO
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
