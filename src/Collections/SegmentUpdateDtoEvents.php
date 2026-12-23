<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventClauseDto;
use \TypedArray\TypedCollection;

final class SegmentUpdateDtoEvents extends TypedCollection
{
    protected EventClauseDto $type;
}
