<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundLineMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundLineMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
