<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DCQLCarrierErrorMap\Item;
use \TypedArray\TypedMap;

final class DCQLCarrierErrorMap extends TypedMap
{
    protected Item $type;
}
