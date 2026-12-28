<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tiktok\Resource1\Reports\Get;

use \InfobipSDK\Collections\Tiktok\Resource1\Reports\Get\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
