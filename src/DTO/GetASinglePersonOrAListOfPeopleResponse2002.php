<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{IamPersonV22ComputedAttributes, IamPersonV22CustomAttributes, Strings};
use \InfobipSDK\Enums\{PersonTypeV3, PublicIamOrigin, PushApiGender};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class GetASinglePersonOrAListOfPeopleResponse2002 extends DTO
{
    public string $address;

    public string $birthDate;

    public string $city;

    #[ResponseOnly]
    public IamPersonV22ComputedAttributes $computedAttributes;

    public IamPersonContactsV2 $contactInformation;

    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    public IamPersonV22CustomAttributes $customAttributes;

    public string $externalId;

    public string $firstName;

    public PushApiGender $gender;

    #[ResponseOnly]
    public int $id;

    #[ResponseOnly]
    public IamIntegrationsV22 $integrations;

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
