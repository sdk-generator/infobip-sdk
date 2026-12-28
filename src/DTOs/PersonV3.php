<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ContactInformationV3Array, Strings};
use \InfobipSDK\Collections\PersonV3\{ComputedAttributes, CustomAttributes};
use \InfobipSDK\Enums\{OriginV3, PersonGenderV3, PersonTypeV3};
use \SDKRuntime\Attributes\{Length, Pattern, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class PersonV3 extends DTO
{
    #[Length(min: 0, max: 256)]
    public string $address;

    public string $birthDate;

    #[Length(min: 0, max: 50)]
    public string $city;

    #[ResponseOnly]
    public ComputedAttributes $computedAttributes;

    public ContactInformationV3Array $contactInformation;

    #[Length(min: 0, max: 50)]
    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $createdBy;

    #[ResponseOnly]
    public OriginV3 $createdFrom;

    public CustomAttributes $customAttributes;

    #[Length(min: 0, max: 256)]
    public string $externalId;

    #[Length(min: 0, max: 255)]
    public string $firstName;

    public PersonGenderV3 $gender;

    #[ResponseOnly]
    public int $id;

    #[Length(min: 0, max: 255)]
    public string $lastName;

    #[Length(min: 0, max: 50)]
    public string $middleName;

    #[ResponseOnly]
    public string $modifiedAt;

    #[ResponseOnly]
    public string $modifiedBy;

    #[ResponseOnly]
    public OriginV3 $modifiedFrom;

    #[Length(min: 0, max: 50)]
    public string $nickName;

    public string $preferredLanguage;

    #[Pattern(''), Length(min: 0, max: 2083)]
    public string $profilePicture;

    public Strings $tags;

    public PersonTypeV3 $type;
}
