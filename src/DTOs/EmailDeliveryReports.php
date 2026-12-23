<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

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
