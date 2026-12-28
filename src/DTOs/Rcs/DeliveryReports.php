<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Rcs;

use \InfobipSDK\Collections\Rcs\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
