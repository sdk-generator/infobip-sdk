<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Gender;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchRequestDto extends DTO
{
    public string $address;

    public string $birthdate;

    public string $country;

    public string $email;

    public string $familyName;

    public string $familyNameAtBirth;

    public Gender $gender;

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
