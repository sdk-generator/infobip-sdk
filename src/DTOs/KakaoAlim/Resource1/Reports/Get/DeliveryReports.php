<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoAlim\Resource1\Reports\Get;

use \InfobipSDK\Collections\KakaoAlim\Resource1\Reports\Get\DeliveryReportArray;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportArray $results;
}
