<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FieldApiResponse;

use \InfobipSDK\Enums\FieldOperatorApiResponse;
use \TypedArray\TypedCollection;

final class Operators extends TypedCollection
{
    protected FieldOperatorApiResponse $type;
}
