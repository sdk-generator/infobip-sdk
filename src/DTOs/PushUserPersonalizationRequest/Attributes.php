<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\PushUserPersonalizationRequest;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\PushUserPersonalizationRequest\Attributes\CustomAttributes;
use \InfobipSDK\Enums\PushApiGender;
use \SDKRuntime\Models\DTO;

final class Attributes extends DTO
{
    public string $birthday;

    public CustomAttributes $customAttributes;

    public string $firstName;

    public PushApiGender $gender;

    public string $lastName;

    public string $middleName;

    public Strings $tags;
}
