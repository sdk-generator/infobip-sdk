<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Webhooks\ReceiveWhatsappSeenReports\Post\SeenReportArray;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class WhatsappDlrSeenReportsResponse extends DTO
{
    #[RequestOnly]
    public SeenReportArray $results;
}
