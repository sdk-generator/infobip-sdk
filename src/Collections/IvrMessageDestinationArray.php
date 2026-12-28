<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IvrMessageDestination;
use \TypedArray\TypedCollection;

final class IvrMessageDestinationArray extends TypedCollection
{
    protected IvrMessageDestination $type;
}
