<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataFilter;

use \InfobipSDK\Enums\CallRecordingDirection;
use \TypedArray\TypedCollection;

final class Directions extends TypedCollection
{
    protected CallRecordingDirection $type;
}
