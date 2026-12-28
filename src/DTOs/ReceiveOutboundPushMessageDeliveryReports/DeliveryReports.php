<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundPushMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundPushMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
