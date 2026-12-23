<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\PageResponseBrandResults;
use \SDKRuntime\Models\DTO;

final class PageResponseBrand extends DTO
{
    public PageInfo $paging;

    public PageResponseBrandResults $results;
}
