<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Persons\ContactInformation\Delete;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\BatchCreateRequest\IamPersonV2\{ComputedAttributes, CustomAttributes};
use \InfobipSDK\DTOs\BatchCreateRequest\IamIntegrationsV2;
use \InfobipSDK\DTOs\PersonDestinationRequest\IamPersonContactsV2;
use \InfobipSDK\Enums\{IamGender, IamOrigin, IamTypeV2};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $address;

    public string $birthDate;

    public string $city;

    #[ResponseOnly]
    public ComputedAttributes $computedAttributes;

    public IamPersonContactsV2 $contactInformation;

    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    public CustomAttributes $customAttributes;

    public string $externalId;

    public string $firstName;

    public IamGender $gender;

    #[ResponseOnly]
    public int $id;

    #[ResponseOnly]
    public IamIntegrationsV2 $integrations;

    public string $lastName;

    public string $middleName;

    #[ResponseOnly]
    public string $modifiedAt;

    #[ResponseOnly]
    public IamOrigin $modifiedFrom;

    #[ResponseOnly]
    public IamOrigin $origin;

    public string $preferredLanguage;

    public string $profilePicture;

    public Strings $tags;

    public IamTypeV2 $type;
}
