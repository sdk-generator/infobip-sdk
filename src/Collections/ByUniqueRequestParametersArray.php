<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ByUniqueRequestParameters;
use \TypedArray\TypedCollection;

final class ByUniqueRequestParametersArray extends TypedCollection
{
    protected ByUniqueRequestParameters $type;
}
