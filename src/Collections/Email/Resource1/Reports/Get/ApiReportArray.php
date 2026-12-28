<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Email\Resource1\Reports\Get;

use \InfobipSDK\DTOs\Email\Resource1\Reports\Get\ApiReport;
use \TypedArray\TypedCollection;

final class ApiReportArray extends TypedCollection
{
    protected ApiReport $type;
}
