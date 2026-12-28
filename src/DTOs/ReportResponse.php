<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ReportResponse\ReportArray;
use \SDKRuntime\Models\DTO;

final class ReportResponse extends DTO
{
    public ReportArray $results;
}
