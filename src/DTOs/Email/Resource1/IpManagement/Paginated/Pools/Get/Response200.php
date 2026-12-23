<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource1\IpManagement\Paginated\Pools\Get;

use \InfobipSDK\Collections\GetAllIpPoolsPaginatedResponse200Results;
use \InfobipSDK\DTOs\PageInfo4;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public PageInfo4 $paging;

    #[Required]
    public GetAllIpPoolsPaginatedResponse200Results $results;
}
