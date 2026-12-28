<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Voice\Resource1\Reports\Get\ReportArray;
use \SDKRuntime\Models\DTO;

final class ReportResponse extends DTO
{
    public ReportArray $results;
}
