<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SingleDestination;
use \TypedArray\TypedCollection;

final class GroupOfDestinationsGroup extends TypedCollection
{
    protected SingleDestination $type;
}
