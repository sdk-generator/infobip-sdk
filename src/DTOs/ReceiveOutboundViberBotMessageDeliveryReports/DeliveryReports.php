<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundViberBotMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundViberBotMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
