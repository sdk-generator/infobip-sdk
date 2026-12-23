<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ReportResponseResults;
use \SDKRuntime\Models\DTO;

final class ReportResponse extends DTO
{
    public ReportResponseResults $results;
}
