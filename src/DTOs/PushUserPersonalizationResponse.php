<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PushUserPersonalizationResponseCustomAttributes, Strings};
use \InfobipSDK\Enums\PushApiGender;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class PushUserPersonalizationResponse extends DTO
{
    public string $birthday;

    public ContactInformation $contactInformation;

    public PushUserPersonalizationResponseCustomAttributes $customAttributes;

    public string $externalId;

    public string $firstName;

    public PushApiGender $gender;

    public string $lastName;

    public string $middleName;

    public Strings $tags;
}
