<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DeliveryReport2;
use \TypedArray\TypedCollection;

final class DeliveryReportsResults extends TypedCollection
{
    protected DeliveryReport2 $type;
}
