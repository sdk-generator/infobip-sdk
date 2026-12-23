<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ResourceOrderType;
use \TypedArray\TypedCollection;

final class GetResourceRequestsQueryType extends TypedCollection
{
    protected ResourceOrderType $type;
}
