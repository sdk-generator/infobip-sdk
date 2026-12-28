<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\ReceiveOutboundSmsMessageReportsV3;

use \InfobipSDK\Collections\ReceiveOutboundSmsMessageReportsV3\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
