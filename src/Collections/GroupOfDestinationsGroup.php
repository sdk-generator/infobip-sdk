<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SingleDestination;
use \TypedArray\TypedCollection;

final class GroupOfDestinationsGroup extends TypedCollection
{
    protected SingleDestination $type;
}
