<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\PageEntityResults;
use \SDKRuntime\Models\DTO;

final class PageEntity extends DTO
{
    public PageInfo4 $paging;

    public PageEntityResults $results;
}
