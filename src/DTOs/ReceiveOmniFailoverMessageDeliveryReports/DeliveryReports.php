<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOmniFailoverMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOmniFailoverMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
