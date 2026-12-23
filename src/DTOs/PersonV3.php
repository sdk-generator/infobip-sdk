<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PersonV3ComputedAttributes, PersonV3ContactInformation, PersonV3CustomAttributes, Strings};
use \InfobipSDK\Enums\{OriginV3, PersonGenderV3, PersonTypeV3};
use \SDKRuntime\Attributes\{Length, Pattern, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class PersonV3 extends DTO
{
    #[Length(min: 0, max: 256)]
    public string $address;

    public string $birthDate;

    #[Length(min: 0, max: 50)]
    public string $city;

    #[ResponseOnly]
    public PersonV3ComputedAttributes $computedAttributes;

    public PersonV3ContactInformation $contactInformation;

    #[Length(min: 0, max: 50)]
    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $createdBy;

    #[ResponseOnly]
    public OriginV3 $createdFrom;

    public PersonV3CustomAttributes $customAttributes;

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
