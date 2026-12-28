<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OverrideArray;
use \InfobipSDK\DTOs\Signals\Resource2\Configs\Blocking\Get\PageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OverridePageResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public OverrideArray $results;
}
