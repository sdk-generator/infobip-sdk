<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\IamAdditionalFieldDataType;
use \TypedArray\TypedMap;

final class IamCustomAttributeObjectSchema extends TypedMap
{
    protected IamAdditionalFieldDataType $type;
}
