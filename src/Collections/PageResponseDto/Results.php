<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PageResponseDto;

use \stdClass;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected stdClass $type;
}
