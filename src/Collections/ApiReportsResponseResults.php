<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApiReport;
use \TypedArray\TypedCollection;

final class ApiReportsResponseResults extends TypedCollection
{
    protected ApiReport $type;
}
