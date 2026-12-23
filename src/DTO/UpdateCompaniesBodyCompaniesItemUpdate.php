<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{IamCompanyV2CustomAttributes, IamCompanyV2ServiceData, Strings};
use \InfobipSDK\Enums\PublicIamOrigin;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class UpdateCompaniesBodyCompaniesItemUpdate extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $accountManager;

    #[Length(min: 0, max: 50)]
    public string $country;

    #[ResponseOnly]
    public string $createdAt;

    public IamCompanyV2CustomAttributes $customAttributes;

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
    public PublicIamOrigin $modifiedFrom;

    #[Required, Length(min: 0, max: 255)]
    public string $name;

    #[Length(min: 0, max: 1023)]
    public string $notes;

    #[ResponseOnly]
    public PublicIamOrigin $origin;

    #[Length(min: 0, max: 255)]
    public string $region;

    #[Length(min: 0, max: 255)]
    public string $segment;

    public IamCompanyV2ServiceData $serviceData;

    public Strings $tags;

    #[Length(min: 0, max: 50)]
    public string $vatNumber;
}
