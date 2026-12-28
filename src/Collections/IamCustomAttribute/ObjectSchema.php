<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\IamCustomAttribute;

use \InfobipSDK\Enums\IamAdditionalFieldDataType;
use \TypedArray\TypedMap;

final class ObjectSchema extends TypedMap
{
    protected IamAdditionalFieldDataType $type;
}
