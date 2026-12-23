<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{PushUserPersonalizationRequestAttributesCustomAttributes, Strings};
use \InfobipSDK\Enums\PushApiGender;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class PushUserPersonalizationRequestAttributes extends DTO
{
    public string $birthday;

    public PushUserPersonalizationRequestAttributesCustomAttributes $customAttributes;

    public string $firstName;

    public PushApiGender $gender;

    public string $lastName;

    public string $middleName;

    public Strings $tags;
}
