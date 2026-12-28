<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundKakaoSangdamMessageDeliveryReports;

use \InfobipSDK\Collections\ReceiveOutboundKakaoSangdamMessageDeliveryReports\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
