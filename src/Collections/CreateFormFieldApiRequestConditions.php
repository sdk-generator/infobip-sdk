<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateFieldConditionApiRequest;
use \TypedArray\TypedCollection;

final class CreateFormFieldApiRequestConditions extends TypedCollection
{
    protected CreateFieldConditionApiRequest $type;
}
