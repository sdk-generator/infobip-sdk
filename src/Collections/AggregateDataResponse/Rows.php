<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataResponse;

use \InfobipSDK\Collections\AggregateDataResponse\Rows\Item;
use \TypedArray\TypedCollection;

final class Rows extends TypedCollection
{
    protected Item $type;
}
