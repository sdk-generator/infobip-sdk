<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IamCustomAttribute;
use \TypedArray\TypedCollection;

final class CustomAttributesResponseCustomAttributes extends TypedCollection
{
    protected IamCustomAttribute $type;
}
