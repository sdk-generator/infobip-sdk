<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\GeneralStatus;
use \TypedArray\TypedCollection;

final class AggregateDataFilterStatusGroups extends TypedCollection
{
    protected GeneralStatus $type;
}
