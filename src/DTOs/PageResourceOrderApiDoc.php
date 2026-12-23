<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResourceOrderApiDocResults;
use \SDKRuntime\Models\DTO;

final class PageResourceOrderApiDoc extends DTO
{
    public PageInfo7 $paging;

    public PageResourceOrderApiDocResults $results;
}
