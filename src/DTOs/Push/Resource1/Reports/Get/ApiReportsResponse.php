<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Push\Resource1\Reports\Get;

use \InfobipSDK\Collections\Push\Resource1\Reports\Get\ApiReportArray;
use \SDKRuntime\Models\DTO;

final class ApiReportsResponse extends DTO
{
    public ApiReportArray $results;
}
