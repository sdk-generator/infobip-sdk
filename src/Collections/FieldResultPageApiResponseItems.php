<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FieldApiResponse;
use \TypedArray\TypedCollection;

final class FieldResultPageApiResponseItems extends TypedCollection
{
    protected FieldApiResponse $type;
}
