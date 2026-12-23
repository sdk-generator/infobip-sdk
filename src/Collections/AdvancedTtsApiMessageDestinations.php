<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Destination;
use \TypedArray\TypedCollection;

final class AdvancedTtsApiMessageDestinations extends TypedCollection
{
    protected Destination $type;
}
