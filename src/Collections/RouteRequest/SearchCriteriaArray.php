<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RouteRequest;

use \InfobipSDK\DTOs\RouteRequest\SearchCriteria;
use \TypedArray\TypedCollection;

final class SearchCriteriaArray extends TypedCollection
{
    protected SearchCriteria $type;
}
