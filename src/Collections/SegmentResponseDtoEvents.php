<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventClauseDto;
use \TypedArray\TypedCollection;

final class SegmentResponseDtoEvents extends TypedCollection
{
    protected EventClauseDto $type;
}
