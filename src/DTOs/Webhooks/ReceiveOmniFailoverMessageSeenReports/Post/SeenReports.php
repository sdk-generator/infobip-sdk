<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverMessageSeenReports\Post;

use \InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverMessageSeenReports\Post\SeenReportArray;
use \SDKRuntime\Models\DTO;

final class SeenReports extends DTO
{
    public SeenReportArray $results;
}
