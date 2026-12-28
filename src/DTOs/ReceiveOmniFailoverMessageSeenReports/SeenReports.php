<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOmniFailoverMessageSeenReports;

use \InfobipSDK\Collections\SeenReports\SeenReportArray;
use \SDKRuntime\Models\DTO;

final class SeenReports extends DTO
{
    public SeenReportArray $results;
}
