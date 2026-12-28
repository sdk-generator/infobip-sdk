<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FieldConditionApiResponse;
use \TypedArray\TypedCollection;

final class FieldConditionApiResponseArray extends TypedCollection
{
    protected FieldConditionApiResponse $type;
}
