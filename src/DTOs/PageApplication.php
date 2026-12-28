<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApplicationArray;
use \SDKRuntime\Models\DTO;

final class PageApplication extends DTO
{
    public PageApplicationPageInfo $paging;

    public ApplicationArray $results;
}
