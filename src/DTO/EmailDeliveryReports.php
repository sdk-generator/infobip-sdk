<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{EmailDeliveryReportsEmailResults, EmailDeliveryReportsResults};
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class EmailDeliveryReports extends DTO
{
    #[RequestOnly]
    public EmailDeliveryReportsEmailResults $emailResults;

    #[Required]
    public EmailDeliveryReportsResults $results;
}
