<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\MessageErrorGroup;
use \TypedArray\TypedCollection;

final class AggregateDataFilterErrorGroups extends TypedCollection
{
    protected MessageErrorGroup $type;
}
