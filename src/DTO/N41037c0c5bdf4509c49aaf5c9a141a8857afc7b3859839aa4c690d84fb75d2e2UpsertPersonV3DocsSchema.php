<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertPersonV3DocsSchemaComputedAttributes,
    N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertPersonV3DocsSchemaContactInformation,
    N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertPersonV3DocsSchemaCustomAttributes, Strings
};
use \InfobipSDK\Enums\{
    N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiGender,
    N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2OriginV3,
    N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2PersonTypeV3
};
use \SDKRuntime\Attributes\{Length, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertPersonV3DocsSchema extends DTO
{
    #[Length(min: 0, max: 256)]
    public string $address;

    public string $birthDate;

    #[Length(min: 0, max: 50)]
    public string $city;

    #[ResponseOnly]
    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertPersonV3DocsSchemaComputedAttributes $computedAttributes;

    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertPersonV3DocsSchemaContactInformation $contactInformation;

    #[Length(min: 0, max: 50)]
    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $createdBy;

    #[ResponseOnly]
    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2OriginV3 $createdFrom;

    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertPersonV3DocsSchemaCustomAttributes $customAttributes;

    #[Length(min: 0, max: 256)]
    public string $externalId;

    #[Length(min: 0, max: 255)]
    public string $firstName;

    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiGender $gender;

    #[ResponseOnly]
    public int $id;

    #[Length(min: 0, max: 255)]
    public string $lastName;

    #[Length(min: 0, max: 50)]
    public string $middleName;

    #[ResponseOnly]
    public string $modifiedAt;

    #[ResponseOnly]
    public string $modifiedBy;

    #[ResponseOnly]
    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2OriginV3 $modifiedFrom;

    #[Length(min: 0, max: 50)]
    public string $nickName;

    public string $preferredLanguage;

    #[Length(min: 0, max: 2083)]
    public string $profilePicture;

    public Strings $tags;

    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2PersonTypeV3 $type;
}
