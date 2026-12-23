<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Gender2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CamaraKycMatchRequestDto extends DTO
{
    public string $address;

    public string $birthdate;

    public string $country;

    public string $email;

    public string $familyName;

    public string $familyNameAtBirth;

    public Gender2 $gender;

    public string $givenName;

    public string $houseNumberExtension;

    public string $idDocument;

    public string $locality;

    public string $middleNames;

    public string $name;

    public string $nameKanaHankaku;

    public string $nameKanaZenkaku;

    #[Required]
    public string $phoneNumber;

    public string $postalCode;

    public string $region;

    public string $streetName;

    public string $streetNumber;
}
