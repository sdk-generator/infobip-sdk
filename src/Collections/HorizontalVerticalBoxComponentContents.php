<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\HorizontalVerticalBoxComponentContentsItem;
use \TypedArray\TypedCollection;

final class HorizontalVerticalBoxComponentContents extends TypedCollection
{
    protected HorizontalVerticalBoxComponentContentsItem $type;
}
