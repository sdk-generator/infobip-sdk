<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundKakaoChinguMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundKakaoChinguMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
