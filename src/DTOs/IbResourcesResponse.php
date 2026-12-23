<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IbResourcesResponseResults;
use \SDKRuntime\Models\DTO;

final class IbResourcesResponse extends DTO
{
    public PageInfo4 $paging;

    public IbResourcesResponseResults $results;
}
