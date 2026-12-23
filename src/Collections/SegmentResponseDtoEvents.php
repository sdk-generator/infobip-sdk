<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventClauseDto;
use \TypedArray\TypedCollection;

final class SegmentResponseDtoEvents extends TypedCollection
{
    protected EventClauseDto $type;
}
