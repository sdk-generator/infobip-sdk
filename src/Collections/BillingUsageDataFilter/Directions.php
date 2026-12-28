<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\BillingUsageDataFilter;

use \InfobipSDK\Enums\WebrtcDirection;
use \TypedArray\TypedCollection;

final class Directions extends TypedCollection
{
    protected WebrtcDirection $type;
}
