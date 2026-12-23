<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SearchCriteria2;
use \TypedArray\TypedCollection;

final class RouteResponseCriteria extends TypedCollection
{
    protected SearchCriteria2 $type;
}
