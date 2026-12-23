<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BlocklistEvent;
use \TypedArray\TypedCollection;

final class BlocklistEventRequestResults extends TypedCollection
{
    protected BlocklistEvent $type;
}
