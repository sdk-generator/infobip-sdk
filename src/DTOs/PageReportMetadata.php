<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ReportMetadataArray;
use \SDKRuntime\Models\DTO;

final class PageReportMetadata extends DTO
{
    public ProvisioningPageInfo $paging;

    public ReportMetadataArray $results;
}
