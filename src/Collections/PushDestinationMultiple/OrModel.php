<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PushDestinationMultiple;

use \InfobipSDK\Collections\PushDestinationMultiple\OrModel\Item;
use \TypedArray\TypedCollection;

final class OrModel extends TypedCollection
{
    protected Item $type;
}
