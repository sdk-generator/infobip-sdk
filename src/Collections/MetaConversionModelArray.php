<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MetaConversionModel;
use \TypedArray\TypedCollection;

final class MetaConversionModelArray extends TypedCollection
{
    protected MetaConversionModel $type;
}
