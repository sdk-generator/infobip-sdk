<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource3\Reports\Get;

use \InfobipSDK\Collections\Sms\Resource3\Reports\Get\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
