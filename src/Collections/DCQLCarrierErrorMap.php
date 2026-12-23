<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DCQLCarrierErrorMapItem;
use \TypedArray\TypedMap;

final class DCQLCarrierErrorMap extends TypedMap
{
    protected DCQLCarrierErrorMapItem $type;
}
