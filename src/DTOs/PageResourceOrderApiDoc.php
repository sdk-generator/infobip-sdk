<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResourceOrderApiDoc\Results;
use \InfobipSDK\DTOs\Resources\Resource1\Requests\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class PageResourceOrderApiDoc extends DTO
{
    public PageInfo $paging;

    public Results $results;
}
