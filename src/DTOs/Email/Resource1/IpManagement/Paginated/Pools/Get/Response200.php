<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\IpManagement\Paginated\Pools\Get;

use \InfobipSDK\Collections\IpPoolDetailResponseArray;
use \InfobipSDK\DTOs\PageApplicationPageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public PageApplicationPageInfo $paging;

    #[Required]
    public IpPoolDetailResponseArray $results;
}
