<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RouteResponse;
use \TypedArray\TypedCollection;

final class RouteResponsePageResults extends TypedCollection
{
    protected RouteResponse $type;
}
