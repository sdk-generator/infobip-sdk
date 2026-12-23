<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RouteResponse;
use \TypedArray\TypedCollection;

final class RouteResponsePageResults extends TypedCollection
{
    protected RouteResponse $type;
}
