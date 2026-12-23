<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SegmentResponseDto;
use \TypedArray\TypedCollection;

final class PageSegmentResponseDtoResults extends TypedCollection
{
    protected SegmentResponseDto $type;
}
