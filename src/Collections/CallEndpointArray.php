<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallEndpoint;
use \TypedArray\TypedCollection;

final class CallEndpointArray extends TypedCollection
{
    protected CallEndpoint $type;
}
