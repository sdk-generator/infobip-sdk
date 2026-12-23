<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Resources\Resource1\Requests\Get\QueryType;
use \TypedArray\TypedCollection;

final class GetResourceRequestsQueryType extends TypedCollection
{
    protected QueryType $type;
}
