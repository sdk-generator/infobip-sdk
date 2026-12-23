<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DestinationAsTo;
use \TypedArray\TypedCollection;

final class GroupDestinationGroup extends TypedCollection
{
    protected DestinationAsTo $type;
}
