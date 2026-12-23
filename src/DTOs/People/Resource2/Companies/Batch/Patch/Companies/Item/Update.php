<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\Companies\Item;

use \InfobipSDK\Collections\{IamCompanyV2CustomAttributes, IamCompanyV2ServiceData, Strings};
use \InfobipSDK\Enums\IamOrigin;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Update extends DTO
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
    public IamOrigin $modifiedFrom;

    #[Required, Length(min: 0, max: 255)]
    public string $name;

    #[Length(min: 0, max: 1023)]
    public string $notes;

    #[ResponseOnly]
    public IamOrigin $origin;

    #[Length(min: 0, max: 255)]
    public string $region;

    #[Length(min: 0, max: 255)]
    public string $segment;

    public IamCompanyV2ServiceData $serviceData;

    public Strings $tags;

    #[Length(min: 0, max: 50)]
    public string $vatNumber;
}
