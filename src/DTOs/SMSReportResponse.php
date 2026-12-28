<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SmsReportArray;
use \SDKRuntime\Models\DTO;

final class SMSReportResponse extends DTO
{
    public SmsReportArray $results;
}
