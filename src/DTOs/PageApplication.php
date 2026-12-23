<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageApplicationResults;
use \SDKRuntime\Models\DTO;

final class PageApplication extends DTO
{
    public PageInfo4 $paging;

    public PageApplicationResults $results;
}
