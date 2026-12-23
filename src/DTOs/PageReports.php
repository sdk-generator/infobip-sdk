<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageReportsResults;
use \SDKRuntime\Models\DTO;

final class PageReports extends DTO
{
    public PageInfo4 $paging;

    public PageReportsResults $results;
}
