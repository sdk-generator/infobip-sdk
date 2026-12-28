<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundAppleMfbMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundAppleMfbMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
