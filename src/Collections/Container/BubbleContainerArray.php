<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Container;

use \InfobipSDK\DTOs\Container\BubbleContainer;
use \TypedArray\TypedCollection;

final class BubbleContainerArray extends TypedCollection
{
    protected BubbleContainer $type;
}
