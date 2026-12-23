<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageReportMetadataResults;
use \SDKRuntime\Models\DTO;

final class PageReportMetadata extends DTO
{
    public PageInfo4 $paging;

    public PageReportMetadataResults $results;
}
