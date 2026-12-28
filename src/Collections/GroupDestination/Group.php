<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\GroupDestination;

use \InfobipSDK\DTOs\Mms\Resource1\Advanced\Post\DestinationTo;
use \TypedArray\TypedCollection;

final class Group extends TypedCollection
{
    protected DestinationTo $type;
}
