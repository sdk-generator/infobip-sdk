<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MMSMoReportResponseResults;
use \SDKRuntime\Models\DTO;

final class MMSMoReportResponse extends DTO
{
    public MMSMoReportResponseResults $results;
}
