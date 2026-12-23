<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSReportResponseResults;
use \SDKRuntime\Models\DTO;

final class SMSReportResponse extends DTO
{
    public SMSReportResponseResults $results;
}
