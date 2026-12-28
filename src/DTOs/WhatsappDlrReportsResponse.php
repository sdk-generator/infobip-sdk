<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Webhooks\ReceiveWhatsappDeliveryReports\Post\DeliveryReportArray;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class WhatsappDlrReportsResponse extends DTO
{
    #[RequestOnly]
    public DeliveryReportArray $results;
}
