<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MMSMoReportArray;
use \SDKRuntime\Models\DTO;

final class MMSMoReportResponse extends DTO
{
    public MMSMoReportArray $results;
}
