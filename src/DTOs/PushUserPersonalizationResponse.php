<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\PushUserPersonalizationResponse\CustomAttributes;
use \InfobipSDK\Enums\PushApiGender;
use \SDKRuntime\Models\DTO;

final class PushUserPersonalizationResponse extends DTO
{
    public string $birthday;

    public ContactInformation $contactInformation;

    public CustomAttributes $customAttributes;

    public string $externalId;

    public string $firstName;

    public PushApiGender $gender;

    public string $lastName;

    public string $middleName;

    public Strings $tags;
}
