<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundMessengerMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundMessengerMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
