<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApiReport2;
use \TypedArray\TypedCollection;

final class ApiReportsResponse2Results extends TypedCollection
{
    protected ApiReport2 $type;
}
