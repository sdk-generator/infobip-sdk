<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\OmniAdvancedRequest;

use \InfobipSDK\DTOs\OmniAdvancedRequest\Destination;
use \TypedArray\TypedCollection;

final class DestinationArray extends TypedCollection
{
    protected Destination $type;
}
