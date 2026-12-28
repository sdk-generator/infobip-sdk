<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DCQLCredentialMap\Item;
use \TypedArray\TypedMap;

final class DCQLCredentialMap extends TypedMap
{
    protected Item $type;
}
