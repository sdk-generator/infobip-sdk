<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DeliveryReport2;
use \TypedArray\TypedCollection;

final class DeliveryReportsResults extends TypedCollection
{
    protected DeliveryReport2 $type;
}
