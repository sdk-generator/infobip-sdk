<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Push;

use \InfobipSDK\Collections\Push\ApiReportArray;
use \SDKRuntime\Models\DTO;

final class ApiReportsResponse extends DTO
{
    public ApiReportArray $results;
}
