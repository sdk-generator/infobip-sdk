<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ReportLineItemArray;
use \SDKRuntime\Models\DTO;

final class PageReports extends DTO
{
    public ProvisioningPageInfo $paging;

    public ReportLineItemArray $results;
}
