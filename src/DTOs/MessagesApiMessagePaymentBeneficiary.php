<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessagePaymentBeneficiaryCountry;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessagePaymentBeneficiary extends DTO
{
    public string $city;

    public MessagesApiMessagePaymentBeneficiaryCountry $country;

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
