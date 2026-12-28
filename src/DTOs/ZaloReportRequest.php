<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ZaloReportSingleArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZaloReportRequest extends DTO
{
    #[Required]
    public ZaloReportSingleArray $results;
}
