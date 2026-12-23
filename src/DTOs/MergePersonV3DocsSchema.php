<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    MergePersonV3DocsSchemaComputedAttributes, MergePersonV3DocsSchemaContactInformation,
    MergePersonV3DocsSchemaCustomAttributes, Strings
};
use \InfobipSDK\Enums\{OriginV3, PersonGenderV3, PersonTypeV3};
use \SDKRuntime\Attributes\{Length, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class MergePersonV3DocsSchema extends DTO
{
    #[Length(min: 0, max: 256)]
    public string $address;

    public string $birthDate;

    #[Length(min: 0, max: 50)]
    public string $city;

    #[ResponseOnly]
    public MergePersonV3DocsSchemaComputedAttributes $computedAttributes;

    public MergePersonV3DocsSchemaContactInformation $contactInformation;

    #[Length(min: 0, max: 50)]
    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $createdBy;

    #[ResponseOnly]
    public OriginV3 $createdFrom;

    public MergePersonV3DocsSchemaCustomAttributes $customAttributes;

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

    #[Length(min: 0, max: 2083)]
    public string $profilePicture;

    public Strings $tags;

    public PersonTypeV3 $type;
}
