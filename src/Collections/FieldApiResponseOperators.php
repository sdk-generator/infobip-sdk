<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\FieldOperatorApiResponse;
use \TypedArray\TypedCollection;

final class FieldApiResponseOperators extends TypedCollection
{
    protected FieldOperatorApiResponse $type;
}
