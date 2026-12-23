<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePaymentBeneficiaryCountry;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePaymentBeneficiary extends DTO
{
    public string $city;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMessagePaymentBeneficiaryCountry $country;

    #[Length(min: 0, max: 100)]
    public string $firstAddressLine;

    #[Length(min: 0, max: 200)]
    public string $name;

    #[Pattern('^[0-9]{6}$')]
    public string $postalCode;

    #[Length(min: 0, max: 100)]
    public string $secondAddressLine;

    public string $state;
}
