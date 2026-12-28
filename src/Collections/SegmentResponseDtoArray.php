<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SegmentResponseDto;
use \TypedArray\TypedCollection;

final class SegmentResponseDtoArray extends TypedCollection
{
    protected SegmentResponseDto $type;
}
