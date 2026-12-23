<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fIamCompanyV2CustomAttributes,
    F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fIamCompanyV2ServiceData, Strings
};
use \InfobipSDK\Enums\N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0PublicIamOrigin;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fIamCompanyV2 extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $accountManager;

    #[Length(min: 0, max: 50)]
    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    public F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fIamCompanyV2CustomAttributes $customAttributes;

    #[Length(min: 0, max: 255)]
    public string $customerStage;

    public Strings $domains;

    public string $externalId;

    #[ResponseOnly]
    public int $id;

    #[Length(min: 0, max: 255)]
    public string $industry;

    #[ResponseOnly]
    public string $modifiedAt;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0PublicIamOrigin $modifiedFrom;

    #[Required, Length(min: 0, max: 255)]
    public string $name;

    #[Length(min: 0, max: 1023)]
    public string $notes;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0PublicIamOrigin $origin;

    #[Length(min: 0, max: 255)]
    public string $region;

    #[Length(min: 0, max: 255)]
    public string $segment;

    public F1f4d23441e1a2e5d9e00e8bea59bdb50b3ee0c91558c0dac55f3a711b5f2d3fIamCompanyV2ServiceData $serviceData;

    public Strings $tags;

    #[Length(min: 0, max: 50)]
    public string $vatNumber;
}
