<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundViberMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundViberMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
