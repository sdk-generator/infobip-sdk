<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FieldConditionApiResponse;
use \TypedArray\TypedCollection;

final class FormFieldApiResponseConditions extends TypedCollection
{
    protected FieldConditionApiResponse $type;
}
