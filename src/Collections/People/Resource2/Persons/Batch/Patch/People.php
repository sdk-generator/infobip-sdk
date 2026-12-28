<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Resource2\Persons\Batch\Patch;

use \InfobipSDK\DTOs\People\Resource2\Persons\Batch\Patch\People\Item;
use \TypedArray\TypedCollection;

final class People extends TypedCollection
{
    protected Item $type;
}
