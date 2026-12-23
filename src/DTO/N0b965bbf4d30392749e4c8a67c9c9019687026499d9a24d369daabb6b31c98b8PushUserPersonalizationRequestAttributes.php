<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushUserPersonalizationRequestA39032df17d444681,
    Strings
};
use \InfobipSDK\Enums\N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiGender;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushUserPersonalizationRequestAttributes extends DTO
{
    public string $birthday;

    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushUserPersonalizationRequestA39032df17d444681 $customAttributes;

    public string $firstName;

    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiGender $gender;

    public string $lastName;

    public string $middleName;

    public Strings $tags;
}
