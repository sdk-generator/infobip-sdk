<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Resource2\Companies\Batch\Patch;

use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\Companies\Item;
use \TypedArray\TypedCollection;

final class Companies extends TypedCollection
{
    protected Item $type;
}
