<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Push\Resource1\Reports\Get;

use \InfobipSDK\DTOs\Push\Resource1\Reports\Get\ApiReport;
use \TypedArray\TypedCollection;

final class ApiReportArray extends TypedCollection
{
    protected ApiReport $type;
}
