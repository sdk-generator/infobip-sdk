<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataFilter;

use \InfobipSDK\Enums\GeneralStatus;
use \TypedArray\TypedCollection;

final class StatusGroups extends TypedCollection
{
    protected GeneralStatus $type;
}
