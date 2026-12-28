<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundInstagramMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundInstagramMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
