<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ReportResponseResults;
use \SDKRuntime\Models\DTO;

final class ReportResponse extends DTO
{
    public ReportResponseResults $results;
}
