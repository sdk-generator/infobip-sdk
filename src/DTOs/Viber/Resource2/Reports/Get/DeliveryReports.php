<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Viber\Resource2\Reports\Get;

use \InfobipSDK\Collections\Viber\Resource2\Reports\Get\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
