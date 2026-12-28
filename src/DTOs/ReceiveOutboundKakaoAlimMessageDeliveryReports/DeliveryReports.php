<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundKakaoAlimMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundKakaoAlimMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
