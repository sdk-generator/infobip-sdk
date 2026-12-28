<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundTiktokMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundTiktokMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
