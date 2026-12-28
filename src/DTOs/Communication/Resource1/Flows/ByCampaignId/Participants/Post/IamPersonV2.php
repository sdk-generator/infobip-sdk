<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Communication\Resource1\Flows\ByCampaignId\Participants\Post;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\Communication\Resource1\Flows\ByCampaignId\Participants\Post\IamPersonV2\{
    ComputedAttributes, CustomAttributes
};
use \InfobipSDK\Enums\{IamGender, PublicIamOrigin, PublicIamTypeV2};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class IamPersonV2 extends DTO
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
    public PublicIamOrigin $modifiedFrom;

    #[ResponseOnly]
    public PublicIamOrigin $origin;

    public string $preferredLanguage;

    public string $profilePicture;

    public Strings $tags;

    public PublicIamTypeV2 $type;
}
