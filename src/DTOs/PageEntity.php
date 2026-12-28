<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EntityArray;
use \SDKRuntime\Models\DTO;

final class PageEntity extends DTO
{
    public PageApplicationPageInfo $paging;

    public EntityArray $results;
}
