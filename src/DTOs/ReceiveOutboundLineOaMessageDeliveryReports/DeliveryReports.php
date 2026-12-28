<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundLineOaMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundLineOaMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
