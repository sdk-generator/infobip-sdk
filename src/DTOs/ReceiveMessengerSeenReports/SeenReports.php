<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveMessengerSeenReports;

use \InfobipSDK\Collections\SeenReportArray;
use \SDKRuntime\Models\DTO;

final class SeenReports extends DTO
{
    public SeenReportArray $results;
}
