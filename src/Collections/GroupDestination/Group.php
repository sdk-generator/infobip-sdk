<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\GroupDestination;

use \InfobipSDK\DTOs\DestinationTo;
use \TypedArray\TypedCollection;

final class Group extends TypedCollection
{
    protected DestinationTo $type;
}
