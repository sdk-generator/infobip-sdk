<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundMmsMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundMmsMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
