<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Email;

use \InfobipSDK\DTOs\Email\ApiReport;
use \TypedArray\TypedCollection;

final class ApiReportArray extends TypedCollection
{
    protected ApiReport $type;
}
