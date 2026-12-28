<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ViberBot\Resource1\Reports\Get;

use \InfobipSDK\Collections\ViberBot\Resource1\Reports\Get\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
