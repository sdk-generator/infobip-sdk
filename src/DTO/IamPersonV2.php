<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{IamPersonV2ComputedAttributes, IamPersonV2CustomAttributes, Strings};
use \InfobipSDK\Enums\{PersonTypeV3, PublicIamOrigin, PushApiGender};
use \SDKRuntime\Attributes\{ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class IamPersonV2 extends DTO
{
    public string $address;

    public string $birthDate;

    public string $city;

    #[ResponseOnly]
    public IamPersonV2ComputedAttributes $computedAttributes;

    public IamPersonContactsV22 $contactInformation;

    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    public IamPersonV2CustomAttributes $customAttributes;

    public string $externalId;

    public string $firstName;

    public PushApiGender $gender;

    #[ResponseOnly]
    public int $id;

    #[ResponseOnly]
    public IamIntegrationsV2 $integrations;

    public string $lastName;

    public string $middleName;

    #[ResponseOnly]
    public string $modifiedAt;

    #[ResponseOnly]
    public PublicIamOrigin $modifiedFrom;

    #[ResponseOnly]
    public PublicIamOrigin $origin;

    public string $preferredLanguage;

    public string $profilePicture;

    public Strings $tags;

    public PersonTypeV3 $type;
}
