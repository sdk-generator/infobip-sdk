<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\SMSReportResponseResults;
use \SDKRuntime\Models\DTO;

final class SMSReportResponse extends DTO
{
    public SMSReportResponseResults $results;
}
