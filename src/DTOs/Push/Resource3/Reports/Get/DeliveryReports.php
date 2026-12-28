<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Push\Resource3\Reports\Get;

use \InfobipSDK\Collections\Push\Resource3\Reports\Get\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
