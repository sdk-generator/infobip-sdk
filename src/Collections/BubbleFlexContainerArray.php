<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BubbleFlexContainer;
use \TypedArray\TypedCollection;

final class BubbleFlexContainerArray extends TypedCollection
{
    protected BubbleFlexContainer $type;
}
