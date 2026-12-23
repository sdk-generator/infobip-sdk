<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\CustomAttributes\ByName\Get;

use \InfobipSDK\Collections\IamCustomAttributeObjectSchema;
use \InfobipSDK\Enums\IamAdditionalFieldDataType;
use \SDKRuntime\Attributes\{Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    public IamAdditionalFieldDataType $dataType;

    #[Length(min: 0, max: 2048)]
    public string $description;

    #[ResponseOnly]
    public string $modifiedAt;

    public string $name;

    public IamCustomAttributeObjectSchema $objectSchema;
}
