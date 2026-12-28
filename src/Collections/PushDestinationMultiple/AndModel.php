<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PushDestinationMultiple;

use \InfobipSDK\Collections\PushDestinationMultiple\AndModel\Item;
use \TypedArray\TypedCollection;

final class AndModel extends TypedCollection
{
    protected Item $type;
}
