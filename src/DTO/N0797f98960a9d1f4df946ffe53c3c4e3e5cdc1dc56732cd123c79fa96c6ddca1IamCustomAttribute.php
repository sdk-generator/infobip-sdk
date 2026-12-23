<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N0797f98960a9d1f4df946ffe53c3c4e3e5cdc1dc56732cd123c79fa96c6ddca1IamCustomAttributeObjectSchema;
use \InfobipSDK\Enums\N9a0795f64a40f2cbc302ee52c186009a1de422921e2055e9284671cdc2107f5bIamAdditionalFieldDataType;
use \SDKRuntime\Attributes\{Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N0797f98960a9d1f4df946ffe53c3c4e3e5cdc1dc56732cd123c79fa96c6ddca1IamCustomAttribute extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    public N9a0795f64a40f2cbc302ee52c186009a1de422921e2055e9284671cdc2107f5bIamAdditionalFieldDataType $dataType;

    #[Length(min: 0, max: 2048)]
    public string $description;

    #[ResponseOnly]
    public string $modifiedAt;

    public string $name;

    public N0797f98960a9d1f4df946ffe53c3c4e3e5cdc1dc56732cd123c79fa96c6ddca1IamCustomAttributeObjectSchema $objectSchema;
}
