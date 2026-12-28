<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email;

use \InfobipSDK\Collections\Email\ApiReportArray;
use \SDKRuntime\Models\DTO;

final class ApiReportsResponse extends DTO
{
    public ApiReportArray $results;
}
