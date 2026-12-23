<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CollectableApiModel;
use \TypedArray\TypedCollection;

final class OptionWithPeriodicCollectApiModelCollectables extends TypedCollection
{
    protected CollectableApiModel $type;
}
