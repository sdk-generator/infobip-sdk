<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Push;

use \InfobipSDK\DTOs\Push\ApiReport;
use \TypedArray\TypedCollection;

final class ApiReportArray extends TypedCollection
{
    protected ApiReport $type;
}
