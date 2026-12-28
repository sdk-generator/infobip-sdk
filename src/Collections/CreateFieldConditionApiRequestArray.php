<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateFieldConditionApiRequest;
use \TypedArray\TypedCollection;

final class CreateFieldConditionApiRequestArray extends TypedCollection
{
    protected CreateFieldConditionApiRequest $type;
}
