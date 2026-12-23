<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ZaloReportRequestResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZaloReportRequest extends DTO
{
    #[Required]
    public ZaloReportRequestResults $results;
}
