<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8;

/**
 * PushUserPersonalizationResponse
 */
final class PushUserPersonalizationResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'tags' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * Format: date-time
     */
    public string $birthday;
    public \InfobipSDK\DTOs\N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8\ContactInformation $contactInformation;
    /**
     * Set of custom key-value pairs where value can be any of `string`, `number`, `boolean`
     */
    public \InfobipSDK\DTOs\N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8\PushUserPersonalizationResponse\CustomAttributesMap $customAttributes;
    /**
     * Id of a user in external system
     */
    public string $externalId;
    /**
     * User first name
     */
    public string $firstName;
    public \InfobipSDK\Enums\PushApiGenderEnum $gender;
    /**
     * User last name
     */
    public string $lastName;
    /**
     * User middle name
     */
    public string $middleName;
    /**
     * Set of string labels attached to the user
     */
    public \TypedArray\StringArray $tags {
        set {
            $this->assigning('tags', $value);
            $this->tags = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'birthday' => is_string($value) ? $this->birthday = $value : parent::assignMember($name, $value),
            'contactInformation' => $value instanceof \stdClass ? $this->contactInformation = new \InfobipSDK\DTOs\N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8\ContactInformation($value) : parent::assignMember($name, $value),
            'customAttributes' => $value instanceof \stdClass ? $this->customAttributes = new \InfobipSDK\DTOs\N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8\PushUserPersonalizationResponse\CustomAttributesMap($value) : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'firstName' => is_string($value) ? $this->firstName = $value : parent::assignMember($name, $value),
            'gender' => is_string($value) ? $this->gender = \InfobipSDK\Enums\PushApiGenderEnum::from($value) : parent::assignMember($name, $value),
            'lastName' => is_string($value) ? $this->lastName = $value : parent::assignMember($name, $value),
            'middleName' => is_string($value) ? $this->middleName = $value : parent::assignMember($name, $value),
            'tags' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->tags = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
