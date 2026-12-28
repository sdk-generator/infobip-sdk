<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataFilter;

use \InfobipSDK\DTOs\AggregateDataFilter\Platform;
use \TypedArray\TypedCollection;

final class PlatformArray extends TypedCollection
{
    protected Platform $type;
}
