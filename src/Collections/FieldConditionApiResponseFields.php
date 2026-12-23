<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ConditionalFieldApiResponse;
use \TypedArray\TypedCollection;

final class FieldConditionApiResponseFields extends TypedCollection
{
    protected ConditionalFieldApiResponse $type;
}
