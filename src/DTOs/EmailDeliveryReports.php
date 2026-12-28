<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailDeliveryReportArray;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class EmailDeliveryReports extends DTO
{
    #[RequestOnly]
    public EmailDeliveryReportArray $emailResults;

    #[Required]
    public EmailDeliveryReportArray $results;
}
