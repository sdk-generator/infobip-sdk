<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Destination;
use \TypedArray\TypedCollection;

final class IvrMessageDestinations extends TypedCollection
{
    protected Destination $type;
}
